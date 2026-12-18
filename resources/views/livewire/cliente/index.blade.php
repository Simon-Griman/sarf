<div class="space-y-6">
    <x-card class="pt-0">
        <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
            <x-text-input
                wire:model.live.debounce.300ms="busqueda"
                placeholder="Buscar por nombre, RIF, dirección o teléfono"
                aria-label="Buscar clientes"
                class="w-full sm:max-w-md"
            />

            @can('clientes.create')
                <x-primary-button wire:click="modalCrear" class="justify-center">
                    <i class="fas fa-user-plus mr-2"></i> Nuevo cliente
                </x-primary-button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left dark:divide-zinc-700">
                <thead>
                    <tr>
                        <th class="bg-gray-50 px-4 py-3 font-medium dark:bg-zinc-700">Nombre</th>
                        <th class="bg-gray-50 px-4 py-3 font-medium dark:bg-zinc-700">RIF</th>
                        <th class="bg-gray-50 px-4 py-3 font-medium dark:bg-zinc-700">Dirección</th>
                        <th class="bg-gray-50 px-4 py-3 font-medium dark:bg-zinc-700">Teléfono</th>
                        @if (auth()->user()->can('clientes.edit') || auth()->user()->can('clientes.destroy'))
                            <th class="bg-gray-50 px-4 py-3 text-right font-medium dark:bg-zinc-700">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-zinc-700 dark:bg-zinc-800">
                    @forelse ($clientes as $cliente)
                        <tr wire:key="cliente-{{ $cliente->id }}" class="text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-zinc-700">
                            <td class="px-4 py-3">{{ $cliente->nombre }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $cliente->rif }}</td>
                            <td class="px-4 py-3">{{ $cliente->direccion }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $cliente->telefono }}</td>
                            @if (auth()->user()->can('clientes.edit') || auth()->user()->can('clientes.destroy'))
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @can('clientes.edit')
                                        <x-edit-button wire:click="modalEditar({{ $cliente->id }})">
                                            <i class="fas fa-pen-to-square"></i> Editar
                                        </x-edit-button>
                                    @endcan
                                    @can('clientes.destroy')
                                        <x-delete-button
                                            class="ml-2"
                                            wire:click="eliminar({{ $cliente->id }})"
                                            wire:confirm="¿Estás seguro de que deseas eliminar este cliente? Esta acción no se puede deshacer."
                                        >
                                            <i class="fas fa-trash"></i> Eliminar
                                        </x-delete-button>
                                    @endcan
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-zinc-400">
                                No se encontraron clientes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $clientes->links() }}
        </div>
    </x-card>

    <div
        x-data="{ open: @entangle('modalOpen') }"
        x-show="open"
        x-effect="if (open) { $nextTick(() => { $refs.focusInput.querySelector('input')?.focus() }) }"
        class="relative z-10"
        aria-labelledby="cliente-modal-title"
        role="dialog"
        aria-modal="true"
        style="display: none;"
    >
        <div
            x-show="open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="fixed inset-0 bg-zinc-500/75 transition-opacity dark:bg-zinc-900/50"
        ></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="open"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="translate-y-4 opacity-0 sm:scale-95"
                    x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                    @click.away="$wire.cerrarModal()"
                    class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-lg bg-white text-left shadow-xl dark:bg-zinc-800"
                >
                    <form wire:submit.prevent="{{ $accion === 'crear' ? 'crear' : 'editar' }}">
                        <div class="border-b border-gray-200 px-4 py-4 dark:border-zinc-700 sm:px-6">
                            <h2 id="cliente-modal-title" class="text-xl font-semibold text-gray-900 dark:text-white">
                                {{ $accion === 'crear' ? 'Crear cliente' : 'Editar cliente' }}
                            </h2>
                        </div>

                        <div class="space-y-4 p-4 sm:p-6">
                            <div x-ref="focusInput">
                                <x-input-label for="cliente-nombre" value="Nombre" />
                                <x-form-text-input id="cliente-nombre" name="nombre" wire:model="nombre" maxlength="255" />
                            </div>

                            <div>
                                <x-input-label for="cliente-rif" value="RIF" />
                                <x-form-text-input id="cliente-rif" name="rif" wire:model="rif" maxlength="255" />
                            </div>

                            <div>
                                <x-input-label for="cliente-direccion" value="Dirección" />
                                <textarea
                                    id="cliente-direccion"
                                    wire:model="direccion"
                                    rows="3"
                                    maxlength="255"
                                    class="block w-full rounded-md border-gray-300 bg-zinc-200 text-gray-800 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-700 dark:text-white dark:focus:border-zinc-600 dark:focus:ring-indigo-600"
                                ></textarea>
                                @error('direccion')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="cliente-telefono" value="Teléfono" />
                                <x-form-text-input
                                    id="cliente-telefono"
                                    name="telefono"
                                    wire:model="telefono"
                                    inputmode="numeric"
                                    pattern="(02|04)[0-9]{9}"
                                    maxlength="11"
                                    placeholder="Ej. 04125551234"
                                />
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-2 border-t border-gray-200 bg-zinc-50 px-4 py-3 dark:border-zinc-700 dark:bg-zinc-800/50 sm:flex-row sm:justify-end sm:px-6">
                            <button
                                type="button"
                                wire:click="cerrarModal"
                                class="inline-flex justify-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-zinc-700 dark:text-white dark:ring-zinc-600 dark:hover:bg-zinc-600"
                            >
                                Cancelar
                            </button>
                            <x-primary-button wire:loading.attr="disabled" wire:target="crear,editar">
                                {{ $accion === 'crear' ? 'Crear cliente' : 'Guardar cambios' }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
