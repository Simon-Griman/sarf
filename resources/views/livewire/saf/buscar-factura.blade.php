<div class="mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-6">
    <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <div class="mb-5">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-400">Consulta SAF</p>
            <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-100">Buscar Facturas</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">Ingresa el número de factura para consultar la factura guardada.</p>
        </div>

        <form wire:submit="buscar" class="flex flex-col gap-3 sm:flex-row sm:items-start">
            <div class="min-w-0 flex-1">
                <label for="buscar_numero_factura" class="sr-only">Número de factura</label>
                <input
                    id="buscar_numero_factura"
                    type="search"
                    wire:model="numero_factura"
                    placeholder="Ejemplo: FAC-000001"
                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 dark:placeholder-zinc-400"
                >
                @error('numero_factura')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="buscar"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 dark:focus:ring-offset-zinc-800"
            >
                <span wire:loading.remove wire:target="buscar">Buscar</span>
                <span wire:loading wire:target="buscar">Buscando...</span>
            </button>
        </form>
    </section>

    @if ($busquedaRealizada && !$factura)
        <div role="status" class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-300">
            No se encontró una factura con el número {{ $numero_factura }}.
        </div>
    @endif

    @if ($factura)
        <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-5 dark:border-zinc-700 dark:bg-zinc-800/80">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Número de factura</p>
                        <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-100">{{ $factura->numero_factura }}</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $factura->anulada ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300' : 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300' }}">
                        {{ $factura->anulada ? 'Anulada' : 'Vigente' }}
                    </span>
                </div>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Número de embarque</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->cargamento?->nro_embarque ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Fecha de inicio</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->fecha_inicio->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Gerencia</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->gerencia }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Cliente</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->cliente }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Buque</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->cargamento?->ruta?->buque ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Observaciones</p>
                    <p class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $factura->observaciones ?: '—' }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-zinc-200 px-6 py-4 dark:border-zinc-700">
                <a
                    href="{{ route('facturas.pdf', $factura) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                >
                    <i class="fas fa-file-pdf"></i>
                    Ver factura PDF
                </a>
                <a
                    href="{{ route('facturas.pdf.descargar', $factura) }}"
                    class="inline-flex items-center gap-2 rounded-md border border-blue-600 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40"
                >
                    <i class="fas fa-download" aria-hidden="true"></i>
                    Descargar Factura
                </a>
                @if ($puedeAnular && ! $factura->anulada)
                    <button
                        type="button"
                        wire:click="anular"
                        wire:confirm="¿Deseas anular esta factura?"
                        wire:loading.attr="disabled"
                        wire:target="anular"
                        class="inline-flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span wire:loading.remove wire:target="anular"><i class="fas fa-ban"></i> Anular Factura</span>
                        <span wire:loading wire:target="anular">Anulando...</span>
                    </button>
                @endif
            </div>
        </section>
    @endif

    <section aria-labelledby="ultimas-facturas" class="space-y-4">
        <div>
            <h2 id="ultimas-facturas" class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Últimas 5 facturas creadas</h2>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Pasa el cursor o enfoca una miniatura para ver y descargar la factura.</p>
        </div>

        @if ($ultimasFacturas->isEmpty())
            <p class="rounded-lg border border-zinc-200 bg-white p-4 text-sm text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                Todavía no hay facturas generadas.
            </p>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($ultimasFacturas as $facturaReciente)
                    <article class="group relative overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="aspect-[3/4] bg-zinc-100 p-3 dark:bg-zinc-700">
                            <div class="flex h-full flex-col border border-zinc-200 bg-white p-3 text-zinc-800 shadow-sm">
                                <div class="flex items-center justify-between border-b border-zinc-200 pb-2">
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-blue-700">Factura</span>
                                    <i class="fas fa-file-invoice text-sm text-blue-600" aria-hidden="true"></i>
                                </div>
                                <p class="mt-3 truncate text-[10px] font-bold">{{ $facturaReciente->numero_factura }}</p>
                                <p class="mt-2 text-[8px] text-zinc-500">Embarque</p>
                                <p class="truncate text-[9px] font-medium">{{ $facturaReciente->cargamento?->nro_embarque ?? '—' }}</p>
                                <div class="mt-3 space-y-1.5">
                                    <div class="h-1 w-full rounded bg-zinc-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-zinc-200"></div>
                                    <div class="h-1 w-2/3 rounded bg-zinc-200"></div>
                                </div>
                                <div class="mt-auto flex items-center justify-between border-t border-zinc-200 pt-2">
                                    <span class="truncate text-[8px] text-zinc-500">{{ $facturaReciente->cliente }}</span>
                                    <span class="ml-1 shrink-0 text-[8px] font-semibold {{ $facturaReciente->anulada ? 'text-red-600' : 'text-green-700' }}">
                                        {{ $facturaReciente->anulada ? 'Anulada' : 'Vigente' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="truncate px-3 py-2 text-center text-xs font-semibold text-zinc-700 dark:text-zinc-200">
                            {{ $facturaReciente->numero_factura }}
                        </div>

                        <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-zinc-950/75 p-3 opacity-100 transition-opacity sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100">
                            <a
                                href="{{ route('facturas.pdf', $facturaReciente) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-white"
                            >
                                <i class="fas fa-eye" aria-hidden="true"></i> Ver
                            </a>
                            <a
                                href="{{ route('facturas.pdf.descargar', $facturaReciente) }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-white px-3 py-2 text-xs font-semibold text-zinc-900 hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-white"
                            >
                                <i class="fas fa-download" aria-hidden="true"></i> Descargar
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
