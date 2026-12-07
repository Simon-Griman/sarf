<?php

namespace App\Livewire;

use App\Models\Foro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Home extends Component
{
    public string $tipo = 'bug';

    public string $descripcion = '';

    protected function rules(): array
    {
        return [
            'tipo' => ['required', 'in:bug,recomendacion'],
            'descripcion' => ['required', 'string', 'max:2000'],
        ];
    }

    public function enviar(): void
    {
        $datos = $this->validate();

        Foro::create([
            ...$datos,
            'user_id' => Auth::id(),
        ]);

        $this->reset('descripcion');
        $this->tipo = 'bug';

        $this->dispatch(
            'notify',
            message: 'Tu aporte fue enviado correctamente.',
            icon: 'success',
            title: '¡Gracias!'
        );
    }

    public function render()
    {
        return view('livewire.home');
    }
}
