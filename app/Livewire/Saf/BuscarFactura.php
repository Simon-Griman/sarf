<?php

namespace App\Livewire\Saf;

use App\Models\Factura;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BuscarFactura extends Component
{
    public string $numero_factura = '';

    public bool $busquedaRealizada = false;

    public ?int $facturaId = null;

    public function updatingNumeroFactura(): void
    {
        $this->busquedaRealizada = false;
        $this->facturaId = null;
    }

    public function buscar(): void
    {
        $this->validate([
            'numero_factura' => ['required', 'string', 'max:20'],
        ], [
            'numero_factura.required' => 'Ingresa el número de factura.',
            'numero_factura.max' => 'El número de factura no puede superar los 20 caracteres.',
        ]);

        $this->numero_factura = strtoupper(trim($this->numero_factura));
        $this->busquedaRealizada = true;
        $this->facturaId = Factura::query()
            ->where('numero_factura', $this->numero_factura)
            ->value('id');
    }

    public function anular(): void
    {
        abort_unless($this->usuarioPuedeAnular(), 403);

        $factura = Factura::query()
            ->where('numero_factura', $this->numero_factura)
            ->firstOrFail();

        if (! $factura->anulada) {
            $factura->update(['anulada' => true]);
        }

        $this->dispatch('notify',
            message: $factura->anulada ? 'Factura anulada correctamente.' : 'La factura ya estaba anulada.',
            icon: 'success',
            title: 'Factura anulada'
        );
    }

    public function render()
    {
        $factura = $this->facturaId
            ? Factura::with([
                'cargamento' => fn ($query) => $query->withTrashed()->with(['ruta', 'operacion']),
            ])->find($this->facturaId)
            : null;
        $puedeAnular = $this->usuarioPuedeAnular();
        $ultimasFacturas = Factura::query()
            ->with([
                'cargamento' => fn ($query) => $query->withTrashed(),
            ])
            ->latest('id')
            ->take(5)
            ->get();

        return view('livewire.saf.buscar-factura', compact('factura', 'puedeAnular', 'ultimasFacturas'));
    }

    private function usuarioPuedeAnular(): bool
    {
        return Auth::user()?->hasAnyRole(['admin', 'super-admin']) ?? false;
    }
}
