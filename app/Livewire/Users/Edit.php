<?php

namespace App\Livewire\Users;

use App\Models\TerminalOrigen;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Edit extends Component
{
    public $user_id;

    public $nombre;

    public $cedula;

    public $correo;

    public $terminal_user;

    public $rol;

    public $selectedRoles = [];

    protected function rules()
    {
        return [
            'nombre' => 'required|max:45',
            'cedula' => ['required', 'integer', 'min:1000000', 'max:40000000', Rule::unique('users', 'cedula')->ignore($this->user_id)->whereNull('deleted_at')],
            'correo' => ['required', 'email', 'max:45', Rule::unique('users', 'email')->ignore($this->user_id)->whereNull('deleted_at')],
            'terminal_user' => 'required',
            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['string', Rule::exists('roles', 'name')],
        ];
    }

    public function mount()
    {
        $user = User::find($this->user_id);

        $this->nombre = $user->name;
        $this->cedula = $user->cedula;
        $this->correo = $user->email;
        $this->terminal_user = $user->terminal_origen_id;

        $this->selectedRoles = $user->roles->pluck('name')->toArray();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        $user = User::findOrFail($this->user_id);

        if ($user->roles->max('peso') >= Auth::user()->roles->max('peso')) {
            return redirect()->route('users.index')->with('error', 'No puedes editar un usuario con el mismo o mayor rol que tú');
        }

        $this->validate();

        $pesoMaximo = Auth::user()->roles->max('peso') ?? 0;

        if (Role::whereIn('name', $this->selectedRoles)->where('peso', '>', $pesoMaximo)->exists()) {
            throw ValidationException::withMessages([
                'selectedRoles' => 'No puedes asignar roles con un peso superior al tuyo.',
            ]);
        }

        $user->update([
            'name' => $this->nombre,
            'email' => $this->correo,
            'cedula' => $this->cedula,
            'terminal_origen_id' => $this->terminal_user,
        ]);

        $user->syncRoles($this->selectedRoles);
        $user->notify(new SystemNotification(
            title: 'Perfil actualizado',
            message: Auth::user()->name.' actualizó tu perfil.',
            icon: 'info',
        ));

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function resetPassword()
    {
        $user = User::find($this->user_id);

        if ($user->roles->max('peso') >= Auth::user()->roles->max('peso')) {
            return redirect()->route('users.index')->with('error', 'No puedes editar un usuario con el mismo o mayor rol que tú');
        }

        $user->update([
            'password' => Hash::make($user->cedula),
        ]);

        return redirect()->route('users.index')->with('success', 'Contraseña reseteada correctamente');
    }

    public function removeTwoFactor()
    {
        $user = User::findOrFail($this->user_id);

        if ($user->roles->max('peso') >= Auth::user()->roles->max('peso')) {
            return redirect()->route('users.index')->with('error', 'No puedes editar un usuario con el mismo o mayor rol que tú');
        }

        if (! $user->two_factor_enabled) {
            return redirect()->route('users.index')->with('error', 'Este usuario no tiene habilitada la autenticación en dos pasos');
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ])->save();

        return redirect()->route('users.index')->with('success', 'Autenticación en dos pasos eliminada correctamente');
    }

    public function render()
    {
        $user = User::find($this->user_id);

        $terminales = TerminalOrigen::orderBy('nombre')->get();

        $roles = Role::all();

        return view('livewire.users.edit', compact('user', 'terminales', 'roles'));
    }
}
