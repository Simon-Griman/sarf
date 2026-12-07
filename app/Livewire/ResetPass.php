<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ResetPass extends Component
{
    public function resetPass($id)
    {
        Gate::authorize('reset-pass');

        $user = User::findOrFail($id);

        abort_if(is_null($user->reset_password_sent_at), 403);

        $pesoObjetivo = $user->roles->max('peso') ?? 0;
        $pesoActor = Auth::user()->roles->max('peso') ?? 0;

        abort_if($pesoObjetivo >= $pesoActor, 403);

        $user->update([
            'password' => Hash::make($user->cedula),
            'reset_password_sent_at' => null,
            'new_user' => '1',
        ]);

        $this->dispatch('notify', 
            message: 'Contraseña reseteada correctamente', 
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function render()
    {
        $users = User::whereNotNull('reset_password_sent_at')->get();

        return view('livewire.reset-pass', compact('users'));
    }
}
