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
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                        Aún no hay reportes ni recomendaciones.
                    </td>
                </tr>
            @endforelse

            <x-slot name="tfoot">
                <tr>
                    <td colspan="4" class="p-2">{{ $foros->links() }}</td>
                </tr>
            </x-slot>
        </x-table>
    </div>
</div>