<?php

namespace App\Livewire;

use App\Models\TerminalDestino;
use App\Models\TerminalOrigen;
use App\Models\Ruta as ModelsRuta;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Ruta extends Component
{
    public $buque, $nro_ruta, $terminal_origen_id, $terminal_destinos_ids = [], $buscarRuta, $ruta, $is_update = false, $ruta_id, $ruta_id_delete;

    public function rules()
    {
        return [
            'buque' => 'required|string|max:45',
            'terminal_origen_id' => 'required',
            'terminal_destinos_ids' => 'required|array',
            'nro_ruta' => [
                'required',
                'integer',
                'max:9999999',
                'min:10000',
                // Ignora soft deletes en la validación porque si existe un soft delete, el método save() lo restaurará
                Rule::unique('rutas', 'nro_ruta')
                    ->whereNull('deleted_at')
                    ->ignore($this->is_update ? $this->ruta_id : null),
            ],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->validate();

        // 1. Buscamos si la ruta existe en la BD (incluyendo eliminadas con trashed)
        $rutaExistente = ModelsRuta::withTrashed()
            ->where('nro_ruta', $this->nro_ruta)
            ->first();

        if ($rutaExistente) {
            // Si estaba eliminada, la restauramos y actualizamos sus valores
            if ($rutaExistente->trashed()) {
                $rutaExistente->restore();
            }

            $rutaExistente->update([
                'buque' => $this->buque,
                'terminal_origen_id' => $this->terminal_origen_id,
            ]);

            $rutaExistente->terminalDestinos()->sync($this->terminal_destinos_ids);
            
            $mensaje = 'La ruta ha sido restaurada y actualizada correctamente.';
        } else {
            // Si es completamente nueva, la creamos
            ModelsRuta::create([
                'buque' => $this->buque,
                'nro_ruta' => $this->nro_ruta,
                'terminal_origen_id' => $this->terminal_origen_id,
            ])->terminalDestinos()->sync($this->terminal_destinos_ids);

            $mensaje = 'Ruta creada correctamente.';
        }

        $this->resetFields();

        $this->dispatch('notify', 
            message: $mensaje, 
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function updatedBuscarRuta($value)
    {
        if (empty($value)) {
            $this->ruta = null;
        }
    }

    public function buscar()
    {
        $this->validate([
            'buscarRuta' => 'required|string|max:255',
        ]);

        $this->ruta = ModelsRuta::with(['terminalOrigen', 'terminalDestinos'])
            ->where('nro_ruta', $this->buscarRuta)
            ->first();
    }

    public function edit($id)
    {
        $ruta = ModelsRuta::with('terminalDestinos')->find($id);

        if ($ruta) {
            $this->ruta_id = $ruta->id;
            $this->buque = $ruta->buque;
            $this->nro_ruta = $ruta->nro_ruta;
            $this->terminal_origen_id = $ruta->terminalOrigen?->id;
            $this->terminal_destinos_ids = $ruta->terminalDestinos->pluck('id')->toArray();

            $this->is_update = true;
        }
    }

    public function update()
    {
        $this->validate();

        $rutaActualizar = ModelsRuta::find($this->ruta_id);
        
        if ($rutaActualizar) {
            $rutaActualizar->update([
                'buque' => $this->buque,
                'nro_ruta' => $this->nro_ruta,
                'terminal_origen_id' => $this->terminal_origen_id,
            ]);

            $rutaActualizar->terminalDestinos()->sync($this->terminal_destinos_ids);
        }

        $this->resetFields();

        $this->dispatch('notify', 
            message: 'Ruta actualizada correctamente', 
            icon: 'success',
            title: '¡Hecho!'
        );
    }

    public function confirmDelete($id)
    {
        if (!ModelsRuta::find($id)) {
            $this->dispatch('notify', 
                message: 'La ruta que intentas eliminar no existe.', 
                icon: 'error',
                title: '¡Error!'
            );
            return;
        }

        if (ModelsRuta::find($id)->cargamentos()->count() > 0) {
            $this->dispatch('notify',
                message: 'No se puede eliminar la ruta porque tiene cargamentos asociados.',
                icon: 'error',
                title: '¡Error!'
            );
            return;
        }

        $this->ruta_id_delete = $id;
        $this->dispatch('open-modal', name: 'delete-route-modal');
    }

    public function delete()
    {
        if ($this->ruta_id_delete) {
            $ruta = ModelsRuta::find($this->ruta_id_delete);
            
            if ($ruta) {
                $ruta->delete();
                
                if ($this->ruta && $this->ruta->id == $this->ruta_id_delete) {
                    $this->ruta = null;
                    $this->buscarRuta = '';
                }
            }

            $this->ruta_id_delete = null;

            $this->dispatch('close-modal', name: 'delete-route-modal');

            $this->dispatch('notify', 
                message: 'Ruta eliminada correctamente', 
                icon: 'success',
                title: '¡Eliminado!'
            );
        }
    }

    public function resetFields()
    {
        $this->buque = '';
        $this->nro_ruta = '';
        $this->terminal_origen_id = '';
        $this->terminal_destinos_ids = [];
        $this->is_update = false;
        $this->ruta_id = null;
    }

    public function render()
    {
        $destinos = TerminalDestino::orderBy('nombre')->get();
        $origenes = TerminalOrigen::orderBy('nombre')->get();

        return view('livewire.ruta', compact('destinos', 'origenes'));
    }
}