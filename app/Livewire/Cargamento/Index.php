<?php

namespace App\Livewire\Cargamento;

use App\Models\Cargamento;
use App\Models\Operacion;
use App\Models\Parcela;
use App\Models\Producto;
use App\Models\TerminalDestino;
use App\Models\TerminalOrigen;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $paginate = 10, $modalOpen = false, $modalOpen2 = false, $modalOpen3 = false, $borrarCargamento, $borrarParcela, $nro_embarque, $documentos, $cargamentoPdf_id=0, $parcelas;

    public $filters = [
        'terminal_origen_id' => '',
        'buque' => '',
        'nro_embarque' => '',
        'nro_ruta' => '',
        'operacion_id' => '',
        'fecha_inicio' => '',
        'fecha_fin' => '',
        'fecha_operacion_inicio' => '',
        'fecha_operacion_fin' => '',
        'nominacion' => '',
        'embarque' => '',
        'cantidad' => '',
        'calidad' => '',
        'hoja_tiempo' => '',
        'acta' => '',
        'ullage_inicial' => '',
        'ullage_final' => '',
    ];

    public $columns = [
        'id' => false,
        //'origen' => true,
        'buque' => true,
        'nro_embarque' => true,
        'nro_ruta' => true,
        'operacion' => true,
        'fecha' => false,
        'fecha_operacion' => false,
        'documentos' => true,
        'parcelas' => true,
    ];

    public function updatingFilters()
    {
        $this->resetPage();
    }

    public function modalBorrar($id)
    {
        $this->nro_embarque = Cargamento::find($id)->nro_embarque;

        $this->borrarCargamento = $id;

        $this->modalOpen = true;
    }

    public function borrar()
    {
        Gate::authorize('cargamento.destroy');

        if (!$this->borrarCargamento) {
             $this->dispatch('notify', 
                message: 'No se ha seleccionado ningún Cargamento para eliminar', 
                icon: 'error',
                title: '¡Error!'
            );
            return;
        }

        // 1. Buscamos y borramos
        $cargamento = Cargamento::find($this->borrarCargamento);
        
        if ($cargamento) {
            $cargamento->delete();
        }

        // 2. Cerramos el modal (esto actualizará el x-show de Alpine automáticamente)
        $this->modalOpen = false;

        // 3. Opcional: Limpiar las variables para la próxima vez
        $this->reset(['borrarCargamento', 'nro_embarque']);

        // 4. Opcional: Lanzar un mensaje de éxito (toast)
        $this->dispatch('notify', 
            message: 'Cargamento eliminado correctamente', 
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function verParcelas($id)
    {
        $cargamento = Cargamento::with('parcelas.terminalDestinos')->find($id);

        // Nos aseguramos con un operador ternario de que si el cargamento no existe,
        // no rompa la aplicación y devuelva una colección vacía.
        $this->parcelas = $cargamento ? $cargamento->parcelas : collect();
        
        $this->modalOpen2 = true;
    }

    public function modalBorrarParcela($id)
    {
        Gate::authorize('parcela.destroy');

        $parcela = Parcela::find($id);

        if ($parcela) {
            $cargamentoId = $parcela->cargamento_id; // Guardamos el ID del cargamento

            // 2. Eliminar la parcela
            $parcela->delete();

            // 3. REFRESCAR la propiedad en memoria con las parcelas que quedan
            $cargamento = Cargamento::with('parcelas.terminalDestinos')->find($cargamentoId);
            $this->parcelas = $cargamento ? $cargamento->parcelas : collect();
            
            // 4. Lanzar notificación de éxito opcional
            $this->dispatch('notify', 
                message: 'Parcela eliminada correctamente', 
                icon: 'success',
                title: '¡Hecho!'
            );
        }
        else {
            // Lanzar notificación de error si la parcela no se encuentra
            $this->dispatch('notify', 
                message: 'No se ha encontrado la parcela para eliminar', 
                icon: 'error',
                title: '¡Error!'
            );
        }
    }

    public function modalDocumento($id)
    {
        $this->documentos = Cargamento::find($id);

        $this->cargamentoPdf_id = $id;

        $this->modalOpen3 = true;
    }

    public function render()
    {
        $cargamentos = Cargamento::with(['ruta.terminalOrigen', 'operacion']);

        // 1. Definimos qué filtros pertenecen a la relación 'ruta'
        $filtrosRuta = ['terminal_origen_id', 'buque', 'nro_ruta'];

        foreach ($this->filters as $column => $value)
        {
            if (!empty($value) && !in_array($column, ['fecha_inicio', 'fecha_fin', 'fecha_operacion_inicio', 'fecha_operacion_fin']))
            {
                // Determinar si el filtro es por coincidencia exacta o LIKE
                $isId = str_ends_with($column, '_id');

                // 2. Si el campo pertenece a la ruta, filtramos a través de la relación
                if (in_array($column, $filtrosRuta)) {
                    $cargamentos->whereHas('ruta', function ($query) use ($column, $value, $isId) {
                        if ($isId) {
                            $query->where($column, $value);
                        } else {
                            $query->where($column, 'like', '%' . $value . '%');
                        }
                    });
                } 
                // 3. Si pertenece a la tabla Cargamento, se queda como estaba
                else {
                    if ($isId) {
                        $cargamentos->where($column, $value);
                    } else {
                        $cargamentos->where($column, 'like', '%' . $value . '%');
                    }
                }
            }
        }

        // 1. Si el usuario llenó AMBOS campos de fecha
        if (!empty($this->filters['fecha_inicio']) && !empty($this->filters['fecha_fin'])) {
            $cargamentos->whereBetween('cargamentos.created_at', [
                $this->filters['fecha_inicio'] . ' 00:00:00', // Desde el primer segundo del inicio
                $this->filters['fecha_fin'] . ' 23:59:59'    // Hasta el último segundo del fin
            ]);
        } 
        // 2. Si solo llenó la fecha de inicio, filtramos ese día exacto
        elseif (!empty($this->filters['fecha_inicio'])) {
            $cargamentos->whereDate('cargamentos.created_at', $this->filters['fecha_inicio']);
        }

        if (!empty($this->filters['fecha_operacion_inicio']) && !empty($this->filters['fecha_operacion_fin'])) {
            $cargamentos->whereBetween('cargamentos.fecha_operacion', [
                $this->filters['fecha_operacion_inicio'] . ' 00:00:00',
                $this->filters['fecha_operacion_fin'] . ' 23:59:59'
            ]);
        } 
        elseif (!empty($this->filters['fecha_operacion_inicio'])) {
            $cargamentos->whereDate('cargamentos.fecha_operacion', $this->filters['fecha_operacion_inicio']);
        }

        $cargamentos = $cargamentos->latest()->paginate($this->paginate);

        $origenes = TerminalOrigen::orderBy('nombre')->get();
        $destinos = TerminalDestino::orderBy('nombre')->get();
        $operaciones = Operacion::orderBy('nombre')->get();
        $productos = Producto::orderBy('nombre')->get();

        return view('livewire.cargamento.index', compact('cargamentos', 'origenes', 'destinos', 'operaciones', 'productos'));
    }
}
