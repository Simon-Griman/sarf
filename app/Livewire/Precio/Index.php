<?php

namespace App\Livewire\Precio;

use App\Models\Precio;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $modalOpen = false;

    public string $accion = 'crear';

    public ?int $precioId = null;

    public string $valor_minimo = '';

    public string $valor_maximo = '';

    public string $precio = '';

    public string $busqueda = '';

    protected function rules(): array
    {
        return [
            'valor_minimo' => [
                'required',
                'integer',
                'min:1',
            ],
            'valor_maximo' => ['required', 'integer', 'gte:valor_minimo'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
        ];
    }

    protected function messages(): array
    {
        return [
            'valor_minimo.required' => 'El valor mínimo es obligatorio.',
            'valor_minimo.integer' => 'El valor mínimo debe ser un número entero.',
            'valor_minimo.min' => 'El valor mínimo debe ser mayor que cero.',
            'valor_maximo.required' => 'El valor máximo es obligatorio.',
            'valor_maximo.integer' => 'El valor máximo debe ser un número entero.',
            'valor_maximo.gte' => 'El valor máximo debe ser mayor o igual al valor mínimo.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.decimal' => 'El precio debe tener como máximo dos decimales.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio no puede superar 99.999.999,99.',
        ];
    }

    public function mount(): void
    {
        $this->ensureCan('precios.index');
    }

    public function updatedBusqueda(): void
    {
        $this->resetPage();
    }

    public function modalCrear(): void
    {
        $this->ensureCan('precios.create');
        $this->resetForm();
        $this->accion = 'crear';
        $this->modalOpen = true;
    }

    public function crear(): void
    {
        $this->ensureCan('precios.create');

        Precio::create($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Precio por rango creado correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function modalEditar(int $precioId): void
    {
        $this->ensureCan('precios.edit');

        $precio = Precio::findOrFail($precioId);

        $this->precioId = $precio->id;
        $this->valor_minimo = (string) $precio->valor_minimo;
        $this->valor_maximo = (string) $precio->valor_maximo;
        $this->precio = (string) $precio->precio;
        $this->accion = 'editar';
        $this->modalOpen = true;
    }

    public function editar(): void
    {
        $this->ensureCan('precios.edit');

        $precio = $this->currentPrecio();
        $precio->update($this->validate());

        $this->modalOpen = false;
        $this->resetForm();

        $this->dispatch('notify',
            message: 'Precio por rango actualizado correctamente.',
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function eliminar(int $precioId): void
    {
        $this->ensureCan('precios.destroy');

        Precio::findOrFail($precioId)->delete();

        $this->dispatch('notify',
            message: 'Precio por rango eliminado correctamente.',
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
        $this->ensureCan('precios.index');

        $termino = trim($this->busqueda);

        $precios = Precio::query()
            ->when($termino !== '', function (Builder $query) use ($termino) {
                $query->where('valor_minimo', 'like', "%{$termino}%")
                    ->orWhere('valor_maximo', 'like', "%{$termino}%");
            })
            ->orderBy('valor_minimo')
            ->orderBy('valor_maximo')
            ->paginate(10);

        return view('livewire.precio.index', compact('precios'));
    }

    private function ensureCan(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    private function currentPrecio(): Precio
    {
        abort_if($this->precioId === null, 404);

        return Precio::findOrFail($this->precioId);
    }

    private function resetForm(): void
    {
        $this->reset('precioId', 'valor_minimo', 'valor_maximo', 'precio');
        $this->resetValidation();
    }
}
