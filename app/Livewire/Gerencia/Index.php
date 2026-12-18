<?php

namespace App\Livewire\Gerencia;

use App\Models\Gerencia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $modalOpen = false;

    public string $accion = 'crear';

    public ?int $gerenciaId = null;

    public string $nombre = '';

    public string $busqueda = '';

    protected function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('gerencias', 'nombre')->ignore($this->gerenciaId),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'nombre.unique' => 'Ya existe una gerencia con este nombre.',
        ];
    }

    public function mount(): void
    {
        $this->ensureCan('gerencias.index');
    }

    public function updatedBusqueda(): void
    {
        $this->resetPage();
    }

    public function modalCrear(): void
    {
        $this->ensureCan('gerencias.create');
        $this->resetForm();
        $this->accion = 'crear';
        $this->modalOpen = true;
    }

    public function crear(): void
    {
        $this->ensureCan('gerencias.create');

        Gerencia::create($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Gerencia creada correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function modalEditar(int $gerenciaId): void
    {
        $this->ensureCan('gerencias.edit');

        $gerencia = Gerencia::findOrFail($gerenciaId);

        $this->gerenciaId = $gerencia->id;
        $this->nombre = $gerencia->nombre;
        $this->accion = 'editar';
        $this->modalOpen = true;
    }

    public function editar(): void
    {
        $this->ensureCan('gerencias.edit');

        $gerencia = $this->currentGerencia();
        $gerencia->update($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Gerencia actualizada correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function eliminar(int $gerenciaId): void
    {
        $this->ensureCan('gerencias.destroy');

        Gerencia::findOrFail($gerenciaId)->delete();

        $this->dispatch('notify',
            message: 'Gerencia eliminada correctamente.',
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
        $this->ensureCan('gerencias.index');

        $termino = trim($this->busqueda);

        $gerencias = Gerencia::query()
            ->when($termino !== '', function (Builder $query) use ($termino) {
                $query->where('nombre', 'like', "%{$termino}%");
            })
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.gerencia.index', compact('gerencias'));
    }

    private function ensureCan(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    private function currentGerencia(): Gerencia
    {
        abort_if($this->gerenciaId === null, 404);

        return Gerencia::findOrFail($this->gerenciaId);
    }

    private function resetForm(): void
    {
        $this->reset('gerenciaId', 'nombre');
        $this->resetValidation();
    }
}
