<?php

namespace App\Livewire\Foros;

use App\Models\Foro;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function resolverSolicitud(int $foroId, string $estado): void
    {
        abort_unless($this->usuarioPuedeResolver(), 403);
        Gate::authorize('foro.index');

        abort_unless(in_array($estado, ['aprobado', 'denegado'], true), 422);

        $foro = Foro::query()->with('user')->findOrFail($foroId);

        $actualizado = Foro::query()
            ->whereKey($foroId)
            ->where('estado', 'pendiente')
            ->update([
                'estado' => $estado,
                'updated_at' => now(),
            ]);

        if (! $actualizado) {
            $this->dispatch('notify',
                message: 'Esta solicitud ya fue resuelta.',
                icon: 'info',
                title: 'Sin cambios'
            );

            return;
        }

        if ($foro->user) {
            $aceptada = $estado === 'aprobado';
            $tipo = $foro->tipo === 'bug' ? 'reporte' : 'recomendación';

            $foro->user->notify(new SystemNotification(
                title: $aceptada ? 'Solicitud aceptada' : 'Solicitud rechazada',
                message: "Tu solicitud de {$tipo} fue ".($aceptada ? 'aceptada.' : 'rechazada.'),
                url: route('home'),
                icon: $aceptada ? 'success' : 'error',
            ));
        }

        $this->dispatch('notify',
            message: $estado === 'aprobado' ? 'Solicitud aprobada.' : 'Solicitud denegada.',
            icon: 'success',
            title: 'Estado actualizado'
        );
    }

    public function render()
    {
        $usuario = Auth::user();
        abort_unless($usuario, 403);

        $consulta = Foro::with('user')->latest();

        if (! Gate::allows('foro.index')) {
            $consulta->where('user_id', $usuario->id);
        }

        $foros = $consulta->paginate(15);
        $puedeResolver = $this->usuarioPuedeResolver();

        return view('livewire.foros.index', compact('foros', 'puedeResolver'));
    }

    private function usuarioPuedeResolver(): bool
    {
        return Auth::user()?->hasAnyRole(['admin', 'super-admin']) ?? false;
    }
}
