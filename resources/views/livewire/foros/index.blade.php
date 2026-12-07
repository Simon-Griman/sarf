<div class="flex h-full min-h-0 flex-col">
    <div class="mb-4 flex-none">
        <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Reportes y recomendaciones</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Aportes enviados por los usuarios del sistema.</p>
    </div>

    <div class="min-h-0 flex-1">
        <x-table height="h-full">
            <x-slot name="thead">
                <tr class="text-left text-zinc-900 dark:text-zinc-100">
                    <th class="whitespace-nowrap px-4 py-3.5 text-sm font-medium">Tipo</th>
                    <th class="px-4 py-3.5 text-sm font-medium">Descripción</th>
                    <th class="whitespace-nowrap px-4 py-3.5 text-sm font-medium">Usuario</th>
                    <th class="whitespace-nowrap px-4 py-3.5 text-sm font-medium">Fecha de envío</th>
                    <th class="whitespace-nowrap px-4 py-3.5 text-sm font-medium">Estado</th>
                    @if ($puedeResolver)
                        <th class="whitespace-nowrap px-4 py-3.5 text-sm font-medium">Acciones</th>
                    @endif
                </tr>
            </x-slot>

            @forelse ($foros as $foro)
                <tr wire:key="foro-{{ $foro->id }}" class="text-zinc-700 transition-colors duration-200 hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-700/50">
                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                        {{ $foro->tipo === 'bug' ? 'Reporte de bug' : 'Recomendación' }}
                    </td>
                    <td class="max-w-xl whitespace-pre-line px-4 py-4 text-sm">{{ $foro->descripcion }}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-sm">{{ $foro->user?->name ?? 'Usuario eliminado' }}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-sm">{{ $foro->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                        @php
                            $estadoClases = match ($foro->estado) {
                                'aprobado' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                                'denegado' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                default => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                            };
                        @endphp
                        <span class="inline-flex rounded-md px-2 py-1 text-xs font-medium {{ $estadoClases }}">
                            {{ ucfirst($foro->estado ?? 'pendiente') }}
                        </span>
                    </td>
                    @if ($puedeResolver)
                        <td class="whitespace-nowrap px-4 py-4 text-sm">
                            @if ($foro->estado === 'pendiente')
                                <div class="flex items-center gap-2">
                                    <button type="button" wire:click="resolverSolicitud({{ $foro->id }}, 'aprobado')" wire:loading.attr="disabled" wire:target="resolverSolicitud" title="Aprobar solicitud" class="inline-flex items-center gap-1 rounded-md bg-green-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-green-700 disabled:opacity-50">
                                        <i class="fas fa-check" aria-hidden="true"></i> Aprobar
                                    </button>
                                    <button type="button" wire:click="resolverSolicitud({{ $foro->id }}, 'denegado')" wire:loading.attr="disabled" wire:target="resolverSolicitud" title="Denegar solicitud" class="inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-red-700 disabled:opacity-50">
                                        <i class="fas fa-times" aria-hidden="true"></i> Denegar
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">Resuelta</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $puedeResolver ? 6 : 5 }}" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                        Aún no hay reportes ni recomendaciones.
                    </td>
                </tr>
            @endforelse

            <x-slot name="tfoot">
                <tr>
                    <td colspan="{{ $puedeResolver ? 6 : 5 }}" class="p-2">{{ $foros->links() }}</td>
                </tr>
            </x-slot>
        </x-table>
    </div>
</div>