<?php

use App\Livewire\Saf\BuscarEmbarque;
use App\Models\Cargamento;
use App\Models\Inspector;
use App\Models\Operacion;
use App\Models\Ruta;
use App\Models\TerminalOrigen;
use Livewire\Livewire;

test('SAF search returns shipment information for an exact shipment number', function () {
    $terminal = TerminalOrigen::create(['nombre' => 'Terminal Norte']);
    $ruta = Ruta::create([
        'buque' => 'Buque de prueba',
        'nro_ruta' => 12345,
        'terminal_origen_id' => $terminal->id,
    ]);
    $operacion = Operacion::create(['nombre' => 'Carga']);
    $inspector = Inspector::create(['nombre' => 'Inspector de prueba']);

    Cargamento::create([
        'nro_embarque' => 123456789012,
        'fecha_operacion' => '2026-06-01',
        'ruta_id' => $ruta->id,
        'operacion_id' => $operacion->id,
        'inspector_id' => $inspector->id,
    ]);

    Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', '123456789012')
        ->call('buscar')
        ->assertHasNoErrors()
        ->assertSee('123456789012')
        ->assertSee('Buque de prueba')
        ->assertSee('Terminal Norte')
        ->assertSee('Inspector de prueba')
        ->assertSee('Carga')
        ->assertSee('Fecha de inicio')
        ->assertSee('Gerencia')
        ->assertSee('Cliente')
        ->assertSee('Observaciones')
        ->assertSee('Generar Factura');
});

test('SAF search shows a message when the shipment number is not found', function () {
    Livewire::test(BuscarEmbarque::class)
        ->set('nro_embarque', '123456789012')
        ->call('buscar')
        ->assertHasNoErrors()
        ->assertSee('No se encontró un embarque con el número 123456789012.');
});
