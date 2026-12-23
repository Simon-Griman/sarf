<?php

use App\Livewire\Saf\BuscarEmbarque;
use App\Livewire\Saf\BuscarFactura;
use App\Models\Cargamento;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Gerencia;
use App\Models\Inspector;
use App\Models\Operacion;
use App\Models\Precio;
use App\Models\Producto;
use App\Models\Role;
use App\Models\Ruta;
use App\Models\TerminalDestino;
use App\Models\TerminalOrigen;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('regenerating an annulled invoice preserves history and assigns the next number', function () {
    Storage::fake('local');

    Cliente::create([
        'nombre' => 'Cliente de prueba',
        'rif' => 'J-98765432-1',
        'direccion' => 'Caracas',
        'telefono' => '04125551234',
    ]);
    Gerencia::create(['nombre' => 'Gerencia de prueba']);
    Gerencia::create(['nombre' => 'Gerencia actualizada']);

    $terminal = TerminalOrigen::create(['nombre' => 'Terminal Norte']);
    $ruta = Ruta::create([
        'buque' => 'Buque de prueba',
        'nro_ruta' => 12345,
        'terminal_origen_id' => $terminal->id,
    ]);
    $operacion = Operacion::create(['nombre' => 'Carga']);
    $inspector = Inspector::create(['nombre' => 'Inspector de prueba']);
    $cargamento = Cargamento::create([
        'nro_embarque' => 123456789012,
        'ruta_id' => $ruta->id,
        'operacion_id' => $operacion->id,
        'inspector_id' => $inspector->id,
    ]);
    $producto = Producto::create(['nombre' => 'Producto de prueba']);
    $cargamento->parcelas()->create([
        'producto_id' => $producto->id,
        'volumen' => 1000,
        'TOV' => 1000,
        'GOV' => 1000,
        'GSV' => 1000,
        'NSV' => 1000,
        'TCV' => 1000,
        'sediment_water' => 0,
        'free_water' => 0,
        'temp' => 60,
        'API' => 30,
        'agua_sedimento' => 0,
        'azufre' => 0,
    ]);

    $this->actingAs(User::factory()->create(['new_user' => false]));

    $invoiceCreation = Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
        ->assertSee('Terminales de destino')
        ->assertSee('Producto')
        ->assertSee('Volumen')
        ->assertDontSee('Determinación')
        ->assertDontSee('TOV')
        ->assertSee('Cliente de prueba')
        ->assertSee('Gerencia de prueba')
        ->assertSee('Selecciona una gerencia')
        ->assertSee('Selecciona un cliente')
        ->set('fecha_inicio', '2026-12-01')
        ->set('gerencia', 'Gerencia de prueba')
        ->set('cliente', 'Cliente de prueba')
        ->set('observaciones', 'Observación inicial')
        ->call('generarFactura')
        ->assertHasNoErrors();

    $factura = Factura::sole();

    $invoiceCreation->assertDispatched('factura-generada');

    expect($factura->cargamento_id)->toBe($cargamento->id);
    expect($factura->numero_factura)->toBe('FAC-000001');

    expect($factura->anulada)->toBeFalse();

    Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
        ->assertSee('Ver factura')
        ->assertSee('href="'.route('facturas.pdf', $factura).'"', false);

    Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
        ->set('gerencia', 'Gerencia actualizada')
        ->call('generarFactura')
        ->assertHasErrors(['factura']);

    $this->assertDatabaseCount('facturas', 1);
    $this->assertDatabaseHas('facturas', [
        'id' => $factura->id,
        'cargamento_id' => $cargamento->id,
        'gerencia' => 'Gerencia de prueba',
        'anulada' => false,
    ]);

    $response = $this->get(route('facturas.pdf', $factura));

    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    $factura->refresh();
    expect($factura->pdf_path)->toBe('facturas/FAC-000001-v4.pdf');
    Storage::disk('local')->assertExists($factura->pdf_path);
    expect(str_starts_with(Storage::disk('local')->get($factura->pdf_path), '%PDF'))->toBeTrue();

    $downloadResponse = $this->get(route('facturas.pdf.descargar', $factura));
    $downloadResponse->assertOk();
    expect($downloadResponse->headers->get('content-disposition'))->toContain('attachment');

    $busquedaFactura = Livewire::test(BuscarFactura::class)
        ->set('numero_factura', strtolower($factura->numero_factura))
        ->call('buscar')
        ->assertHasNoErrors()
        ->assertSee($factura->numero_factura)
        ->assertSee((string) $cargamento->nro_embarque)
        ->assertSee('Cliente de prueba')
        ->assertDontSee('Anular Factura');

    $html = $busquedaFactura->html();
    expect(strpos($html, 'Observación inicial'))
        ->toBeLessThan(strpos($html, 'id="ultimas-facturas"'));
    $busquedaFactura->call('anular')->assertForbidden();

    $administrador = User::factory()->create(['new_user' => false]);
    $administrador->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));
    $this->actingAs($administrador);

    Livewire::test(BuscarFactura::class)
        ->set('numero_factura', $factura->numero_factura)
        ->call('buscar')
        ->assertSee('Anular Factura')
        ->assertSee('Descargar Factura')
        ->assertSee('href="'.route('facturas.pdf.descargar', $factura).'"', false)
        ->call('anular')
        ->assertDispatched('notify')
        ->assertSee('Anulada');

    $factura->refresh();
    expect($factura->anulada)->toBeTrue();

    $regeneracion = Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
        ->assertSet('gerencia', 'Gerencia de prueba')
        ->set('gerencia', 'Gerencia actualizada')
        ->set('observaciones', 'Observación actualizada')
        ->call('generarFactura')
        ->assertHasNoErrors();

    $nuevaFactura = Factura::query()->where('cargamento_id', $cargamento->id)->latest('id')->firstOrFail();
    $regeneracion->assertDispatched('factura-generada');

    $factura->refresh();
    expect($factura->anulada)->toBeTrue();
    expect($factura->numero_factura)->toBe('FAC-000001');
    expect($nuevaFactura->numero_factura)->toBe('FAC-000002');
    expect($nuevaFactura->anulada)->toBeFalse();
    $this->assertDatabaseCount('facturas', 2);
    $this->assertDatabaseHas('facturas', [
        'id' => $nuevaFactura->id,
        'gerencia' => 'Gerencia actualizada',
        'observaciones' => 'Observación actualizada',
        'anulada' => false,
    ]);
    $this->assertDatabaseHas('facturas', [
        'id' => $factura->id,
        'anulada' => true,
        'numero_factura' => 'FAC-000001',
    ]);

    $this->get(route('facturas.pdf', $nuevaFactura))->assertOk();
    $nuevaFactura->refresh();
    Storage::disk('local')->assertExists($factura->pdf_path);
    Storage::disk('local')->assertExists($nuevaFactura->pdf_path);

    Livewire::test(BuscarFactura::class)
        ->set('numero_factura', $factura->numero_factura)
        ->call('buscar')
        ->assertSee('Anulada')
        ->assertSee('FAC-000001');
});

test('invoice generation requires at least one parcela', function () {
    Storage::fake('local');

    Cliente::create([
        'nombre' => 'Cliente de prueba',
        'rif' => 'J-98765432-1',
        'direccion' => 'Caracas',
        'telefono' => '04125551234',
    ]);
    Gerencia::create(['nombre' => 'Gerencia de prueba']);

    $terminal = TerminalOrigen::create(['nombre' => 'Terminal Norte']);
    $ruta = Ruta::create([
        'buque' => 'Buque de prueba',
        'nro_ruta' => 12345,
        'terminal_origen_id' => $terminal->id,
    ]);
    $operacion = Operacion::create(['nombre' => 'Carga']);
    $inspector = Inspector::create(['nombre' => 'Inspector de prueba']);
    $cargamento = Cargamento::create([
        'nro_embarque' => 123456789012,
        'ruta_id' => $ruta->id,
        'operacion_id' => $operacion->id,
        'inspector_id' => $inspector->id,
    ]);

    $this->actingAs(User::factory()->create(['new_user' => false]));

    Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
        ->assertSee('Registra al menos una parcela en el embarque para generar la factura.')
        ->assertDontSee('Generar Factura')
        ->set('fecha_inicio', '2026-12-01')
        ->set('gerencia', 'Gerencia de prueba')
        ->set('cliente', 'Cliente de prueba')
        ->call('generarFactura')
        ->assertHasErrors(['factura' => 'Registra al menos una parcela en el embarque antes de generar la factura.'])
        ->assertNotDispatched('factura-generada');

    $this->assertDatabaseCount('facturas', 0);

    $factura = Factura::create([
        'cargamento_id' => $cargamento->id,
        'fecha_inicio' => '2026-12-01',
        'gerencia' => 'Gerencia de prueba',
        'cliente' => 'Cliente de prueba',
        'pdf_path' => 'facturas/FAC-000001-v3.pdf',
    ]);
    Storage::disk('local')->put($factura->pdf_path, '%PDF-1.4 cached');

    $this->get(route('facturas.pdf', $factura))
        ->assertStatus(422)
        ->assertSee('No se puede generar una factura sin parcelas registradas.');
});

test('invoice search shows the five latest invoices with view and download actions', function () {
    $terminal = TerminalOrigen::create(['nombre' => 'Terminal Norte']);
    $ruta = Ruta::create([
        'buque' => 'Buque de prueba',
        'nro_ruta' => 12345,
        'terminal_origen_id' => $terminal->id,
    ]);
    $operacion = Operacion::create(['nombre' => 'Carga']);
    $inspector = Inspector::create(['nombre' => 'Inspector de prueba']);
    $cargamento = Cargamento::create([
        'nro_embarque' => 123456789012,
        'ruta_id' => $ruta->id,
        'operacion_id' => $operacion->id,
        'inspector_id' => $inspector->id,
    ]);

    foreach (range(1, 6) as $index) {
        Factura::create([
            'cargamento_id' => $cargamento->id,
            'fecha_inicio' => '2026-12-01',
            'gerencia' => 'Gerencia de prueba',
            'cliente' => "Cliente {$index}",
        ]);
    }

    Livewire::test(BuscarFactura::class)
        ->assertSee('Últimas 5 facturas creadas')
        ->assertSee('FAC-000006')
        ->assertSee('FAC-000005')
        ->assertSee('FAC-000004')
        ->assertSee('FAC-000003')
        ->assertSee('FAC-000002')
        ->assertDontSee('>FAC-000001<', false)
        ->assertSee(route('facturas.pdf', 6), false)
        ->assertSee(route('facturas.pdf.descargar', 6), false);
});

test('invoice PDF uses the configured price for the cargamento barrel total', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create(['new_user' => false]));

    $cliente = Cliente::create([
        'nombre' => 'Cliente de prueba',
        'rif' => 'J-98765432-1',
        'direccion' => 'Caracas',
        'telefono' => '04125551234',
    ]);
    $terminal = TerminalOrigen::create(['nombre' => 'Terminal Norte']);
    $ruta = Ruta::create([
        'buque' => 'Buque de prueba',
        'nro_ruta' => 12345,
        'terminal_origen_id' => $terminal->id,
    ]);
    $destino = TerminalDestino::create(['nombre' => 'Terminal Sur']);
    $ruta->terminalDestinos()->attach($destino->id);
    $operacion = Operacion::create(['nombre' => 'Carga']);
    $inspector = Inspector::create(['nombre' => 'Inspector de prueba']);
    $cargamento = Cargamento::create([
        'nro_embarque' => 123456789012,
        'fecha_operacion' => '2026-12-10',
        'ruta_id' => $ruta->id,
        'operacion_id' => $operacion->id,
        'inspector_id' => $inspector->id,
    ]);
    $producto = Producto::create(['nombre' => 'Residuo largo']);
    $cargamento->parcelas()->create([
        'producto_id' => $producto->id,
        'volumen' => 200000,
        'TOV' => 200000,
        'GOV' => 200000,
        'GSV' => 200000,
        'NSV' => 200000,
        'TCV' => 200000,
        'sediment_water' => 0,
        'free_water' => 0,
        'temp' => 60,
        'API' => 30,
        'agua_sedimento' => 0,
        'azufre' => 0,
    ]);
    $cargamento->parcelas()->create([
        'producto_id' => $producto->id,
        'volumen' => 163988,
        'TOV' => 163988,
        'GOV' => 163988,
        'GSV' => 163988,
        'NSV' => 163988,
        'TCV' => 163988,
        'sediment_water' => 0,
        'free_water' => 0,
        'temp' => 60,
        'API' => 30,
        'agua_sedimento' => 0,
        'azufre' => 0,
    ]);
    Precio::create([
        'valor_minimo' => 300000,
        'valor_maximo' => 400000,
        'precio' => 123.45,
    ]);

    $factura = Factura::create([
        'cargamento_id' => $cargamento->id,
        'fecha_inicio' => '2026-12-01',
        'gerencia' => 'Gerencia de prueba',
        'cliente' => $cliente->nombre,
    ]);

    Carbon::setTestNow('2026-12-18 12:00:00');
    $datosPdf = null;
    $pdf = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
    $pdf->shouldReceive('output')->once()->andReturn('%PDF-1.4 test');

    Pdf::shouldReceive('loadView')
        ->once()
        ->with('pdfs.factura', \Mockery::on(function (array $datos) use (&$datosPdf) {
            $datosPdf = $datos;

            return $datos['totalBarriles'] === 363988
                && (float) $datos['precio'] === 123.45
                && $datos['fechaFinal'] === '2026-12-10';
        }))
        ->andReturn($pdf);

    $pdfAnterior = 'facturas/'.$factura->numero_factura.'-v2.pdf';
    Storage::disk('local')->put($pdfAnterior, '%PDF-1.4 versión anterior');
    $factura->update(['pdf_path' => $pdfAnterior]);

    $this->get(route('facturas.pdf', $factura))->assertOk();
    Carbon::setTestNow();
    expect($factura->fresh()->pdf_path)->toBe('facturas/'.$factura->numero_factura.'-v4.pdf');

    $html = view('pdfs.factura', $datosPdf)->render();
    $itemsTableEnd = strpos($html, '</table>', strpos($html, '<table class="items">'));
    $summaryTableEnd = strpos($html, '</table>', strpos($html, '<table class="invoice-summary">'));
    $qrPosition = strpos($html, '<div class="qr-container">');
    expect($itemsTableEnd)->toBeInt()->toBeLessThan($summaryTableEnd);
    expect($summaryTableEnd)->toBeInt()->toBeLessThan($qrPosition);

    expect($html)
        ->toContain('DESCRIPCIÓN')
        ->toContain('PRECIO UNITARIO')
        ->toContain('RESIDUO LARGO')
        ->toContain('VOL NETO EN BARRILES @60° F:200.000')
        ->toContain('VOL NETO EN BARRILES @60° F:163.988')
        ->toContain('Bs. 123,45')
        ->toContain('Bs. 19,75')
        ->toContain('Bs. 143,20')
        ->toContain('CIENTO CUARENTA Y TRES CON 20/100')
        ->toContain('TOTAL BASE IMPONIBLE:')
        ->toContain('IVA 16% (Bs):')
        ->toContain('TOTAL A PAGAR (Bs):')
        ->toContain('FAVOR DEPOSITAR EN LA CTA. CTE. #0102-0762-21-0000011853')
        ->toContain('BANCO DE VENEZUELA')
        ->toContain('FECHA: 18/12/2026')
        ->toContain('DEL 01/12/2026 HASTA EL 10/12/2026')
        ->toContain('GERENCIA DE PRUEBA')
        ->toContain('data:image/png;base64,')
        ->not->toContain('Documento preliminar');

    foreach ([
        'Carga' => ['Terminal Norte', 'Terminal Sur'],
        'Exportación' => ['Terminal Norte', 'Terminal Sur'],
        'Descarga' => ['Terminal Sur', 'Terminal Norte'],
        'Importación' => ['Terminal Sur', 'Terminal Norte'],
    ] as $nombreOperacion => [$terminalVisible, $terminalOculto]) {
        $operacion->update(['nombre' => $nombreOperacion]);
        $datosPdf['factura']->setRelation('cargamento', Cargamento::with([
            'ruta.terminalOrigen',
            'ruta.terminalDestinos',
            'operacion',
            'parcelas.producto',
        ])->findOrFail($cargamento->id));

        $html = view('pdfs.factura', $datosPdf)->render();
        expect($html)->toContain(strtoupper($terminalVisible))
            ->not->toContain(strtoupper($terminalOculto));
    }
});
