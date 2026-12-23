<?php

namespace App\Livewire\Saf;

use App\Models\Cargamento;
use App\Models\Cliente;
use App\Models\Gerencia;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class BuscarEmbarque extends Component
{
    public string $nro_embarque = '';

    public bool $busquedaRealizada = false;

    public ?int $cargamentoId = null;

    public string $fecha_inicio = '';

    public string $gerencia = '';

    public string $cliente = '';

    public string $observaciones = '';

    public function updatingNroEmbarque(): void
    {
        $this->busquedaRealizada = false;
        $this->cargamentoId = null;
        $this->reset(['fecha_inicio', 'gerencia', 'cliente', 'observaciones']);
    }

    public function buscar(): void
    {
        $this->validate([
            'nro_embarque' => ['required', 'integer', 'min:100000', 'max:9999999999999'],
        ], [
            'nro_embarque.required' => 'Ingresa el número de embarque.',
            'nro_embarque.integer' => 'El número de embarque debe contener solo números.',
            'nro_embarque.min' => 'El número de embarque debe tener al menos 6 dígitos.',
            'nro_embarque.max' => 'El número de embarque no puede tener más de 13 dígitos.',
        ]);

        $this->busquedaRealizada = true;
        $cargamento = Cargamento::with('ultimaFactura')
            ->where('nro_embarque', $this->nro_embarque)
            ->first();

        $this->cargamentoId = $cargamento?->id;
        $this->fecha_inicio = $cargamento?->ultimaFactura?->fecha_inicio?->format('Y-m-d') ?? '';
        $this->gerencia = $cargamento?->ultimaFactura?->gerencia ?? '';
        $this->cliente = $cargamento?->ultimaFactura?->cliente ?? '';
        $this->observaciones = $cargamento?->ultimaFactura?->observaciones ?? '';
    }

    public function generarFactura(): void
    {
        $datos = $this->validate([
            'nro_embarque' => ['required', 'integer', 'min:100000', 'max:9999999999999'],
            'fecha_inicio' => ['required', 'date'],
            'gerencia' => ['required', 'string', 'max:150', Rule::exists('gerencias', 'nombre')],
            'cliente' => ['required', 'string', 'max:150', Rule::exists('clientes', 'nombre')],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ], [
            'fecha_inicio.required' => 'Ingresa la fecha de inicio.',
            'fecha_inicio.date' => 'Ingresa una fecha válida.',
            'gerencia.required' => 'Ingresa la gerencia.',
            'gerencia.max' => 'La gerencia no puede superar los 150 caracteres.',
            'gerencia.exists' => 'Selecciona una gerencia registrada.',
            'cliente.required' => 'Selecciona un cliente.',
            'cliente.max' => 'El cliente no puede superar los 150 caracteres.',
            'cliente.exists' => 'Selecciona un cliente registrado.',
            'observaciones.max' => 'Las observaciones no pueden superar los 2000 caracteres.',
        ]);

        $factura = DB::transaction(function () use ($datos) {
            $cargamento = Cargamento::query()
                ->where('nro_embarque', $datos['nro_embarque'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $cargamento->parcelas()->exists()) {
                $this->addError('factura', 'Registra al menos una parcela en el embarque antes de generar la factura.');

                return null;
            }

            $ultimaFactura = $cargamento->facturas()->latest('id')->lockForUpdate()->first();

            if ($ultimaFactura && ! $ultimaFactura->anulada) {
                $this->addError('factura', 'Anula la factura vigente antes de generar una nueva.');

                return null;
            }

            return $cargamento->facturas()->create([
                'fecha_inicio' => $datos['fecha_inicio'],
                'gerencia' => $datos['gerencia'],
                'cliente' => $datos['cliente'],
                'observaciones' => $datos['observaciones'] ?? null,
                'pdf_path' => null,
                'anulada' => false,
            ]);
        });

        if (! $factura) {
            return;
        }

        $this->dispatch('factura-generada', url: route('facturas.pdf', $factura));
    }

    public function render()
    {
        $clientes = Cliente::query()->orderBy('nombre')->get();
        $gerencias = Gerencia::query()->orderBy('nombre')->get();

        $cargamento = $this->cargamentoId
            ? Cargamento::with([
                'ruta.terminalOrigen',
                'ruta.terminalDestinos',
                'operacion',
                'inspector',
                'parcelas.producto',
                'parcelas.terminalDestinos',
                'ultimaFactura',
            ])->find($this->cargamentoId)
            : null;

        return view('livewire.saf.buscar-embarque', compact('cargamento', 'clientes', 'gerencias'));
    }
}
