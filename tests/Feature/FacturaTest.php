<?php

use App\Livewire\Saf\BuscarEmbarque;
use App\Livewire\Saf\BuscarFactura;
use App\Models\Cargamento;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Gerencia;
use App\Models\Inspector;
use App\Models\Operacion;
use App\Models\Role;
use App\Models\Ruta;
use App\Models\TerminalOrigen;
use App\Models\User;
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

    $this->actingAs(User::factory()->create(['new_user' => false]));

    $invoiceCreation = Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', (string) $cargamento->nro_embarque)
        ->call('buscar')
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
    expect($factura->pdf_path)->toBe('facturas/FAC-000001.pdf');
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
