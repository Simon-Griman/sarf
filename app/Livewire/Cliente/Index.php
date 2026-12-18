<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $modalOpen = false;

    public string $accion = 'crear';

    public ?int $clienteId = null;

    public string $nombre = '';

    public string $rif = '';

    public string $direccion = '';

    public string $telefono = '';

    public string $busqueda = '';

    protected function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'rif' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'digits:11', 'regex:/\A(02|04)[0-9]{9}\z/'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'rif.required' => 'El RIF es obligatorio.',
            'rif.max' => 'El RIF no puede superar los 255 caracteres.',
            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.max' => 'La dirección no puede superar los 255 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.digits' => 'El teléfono debe tener exactamente 11 dígitos.',
            'telefono.regex' => 'El teléfono debe contener solo números y comenzar por 02 o 04.',
        ];
    }

    public function mount(): void
    {
        $this->ensureCan('clientes.index');
    }

    public function updatedBusqueda(): void
    {
        $this->resetPage();
    }

    public function modalCrear(): void
    {
        $this->ensureCan('clientes.create');
        $this->resetForm();
        $this->accion = 'crear';
        $this->modalOpen = true;
    }

    public function crear(): void
    {
        $this->ensureCan('clientes.create');

        Cliente::create($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Cliente creado correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function modalEditar(int $clienteId): void
    {
        $this->ensureCan('clientes.edit');

        $cliente = Cliente::findOrFail($clienteId);

        $this->clienteId = $cliente->id;
        $this->nombre = $cliente->nombre;
        $this->rif = $cliente->rif;
        $this->direccion = $cliente->direccion;
        $this->telefono = $cliente->telefono;
        $this->accion = 'editar';
        $this->modalOpen = true;
    }

    public function editar(): void
    {
        $this->ensureCan('clientes.edit');

        $cliente = $this->currentCliente();
        $cliente->update($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Cliente actualizado correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function eliminar(int $clienteId): void
    {
        $this->ensureCan('clientes.destroy');

        Cliente::findOrFail($clienteId)->delete();

        $this->dispatch('notify',
            message: 'Cliente eliminado correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function cerrarModal(): void
    {
        $this->modalOpen = false;
        $this->resetForm();
    }

    public function render()
    {
        $this->ensureCan('clientes.index');

        $termino = trim($this->busqueda);

        $clientes = Cliente::query()
            ->when($termino !== '', function (Builder $query) use ($termino) {
                $query->where(function (Builder $query) use ($termino) {
                    $query->where('nombre', 'like', "%{$termino}%")
                        ->orWhere('rif', 'like', "%{$termino}%")
                        ->orWhere('direccion', 'like', "%{$termino}%")
                        ->orWhere('telefono', 'like', "%{$termino}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.cliente.index', compact('clientes'));
    }

    private function ensureCan(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    private function currentCliente(): Cliente
    {
        abort_if($this->clienteId === null, 404);

        return Cliente::findOrFail($this->clienteId);
    }

    private function resetForm(): void
    {
        $this->reset('clienteId', 'nombre', 'rif', 'direccion', 'telefono');
        $this->resetValidation();
    }
}
