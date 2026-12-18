<div class="mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-6">
    <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <div class="mb-5">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-400">Consulta SAF</p>
            <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-100">Buscar embarque</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">Ingresa el número de embarque para consultar su información.</p>
        </div>

        <form wire:submit="buscar" class="flex flex-col gap-3 sm:flex-row sm:items-start">
            <div class="min-w-0 flex-1">
                <label for="nro_embarque" class="sr-only">Número de embarque</label>
                <input
                    id="nro_embarque"
                    type="search"
                    inputmode="numeric"
                    wire:model="nro_embarque"
                    placeholder="Número de embarque"
                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 dark:placeholder-zinc-400"
                >
                @error('nro_embarque')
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

    @if ($busquedaRealizada && !$cargamento)
        <div role="status" class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-300">
            No se encontró un embarque con el número {{ $nro_embarque }}.
        </div>
    @endif

    @if ($cargamento)
        <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-5 dark:border-zinc-700 dark:bg-zinc-800/80">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Número de embarque</p>
                <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-100">{{ $cargamento->nro_embarque }}</h2>
            </div>

            <div class="space-y-7 p-6">
                <div class="grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(300px,0.8fr)]">
                    <div>
                        <h3 class="mb-4 text-base font-semibold text-zinc-900 dark:text-zinc-100">Datos del embarque</h3>
                        <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Buque</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $cargamento->ruta?->buque ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Número de ruta</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $cargamento->ruta?->nro_ruta ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Operación</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $cargamento->operacion?->nombre ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Fecha de operación</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $cargamento->fecha_operacion ? \Illuminate\Support\Carbon::parse($cargamento->fecha_operacion)->format('d/m/Y') : '—' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Terminal de origen</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $cargamento->ruta?->terminalOrigen?->nombre ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Inspector</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">{{ $cargamento->inspector?->nombre ?? '—' }}</dd>
                            </div>
                            <div class="sm:col-span-2 lg:col-span-3">
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Terminales de destino</dt>
                                <dd class="mt-1 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $cargamento->ruta?->terminalDestinos->pluck('nombre')->join(', ') ?: '—' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <aside class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
                        @php
                            $factura = $cargamento->ultimaFactura;
                            $facturaActiva = $factura && ! $factura->anulada;
                        @endphp
                        <div class="mb-4">
                            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">Datos de la factura</h3>
                            @if ($facturaActiva)
                                <p class="mt-2 flex items-start gap-2 rounded-md border border-amber-400 bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-950 dark:border-amber-400 dark:bg-amber-950 dark:text-amber-100">
                                    <i class="fas fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
                                    <span>La factura está activa. Un administrador debe anularla antes de emitir otra.</span>
                                </p>
                            @elseif ($factura?->anulada)
                                <p class="mt-1 text-xs text-amber-700 dark:text-amber-400">La factura anterior está anulada y se conservará en el historial. Puedes emitir una nueva.</p>
                            @else
                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Completa estos datos para generar el PDF.</p>
                            @endif
                        </div>
                        @error('factura') <p class="mb-3 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror

                        <form
                            wire:submit="generarFactura"
                            x-data="{ pdfWindow: null }"
                            x-on:submit="pdfWindow = window.open('about:blank', '_blank')"
                            x-on:factura-generada.window="if (pdfWindow && !pdfWindow.closed) { pdfWindow.location.href = $event.detail.url; pdfWindow = null; }"
                            class="space-y-3"
                        >
                            <div>
                                <label for="numero_factura" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Número de factura</label>
                                <input
                                    id="numero_factura"
                                    type="text"
                                    value="{{ $facturaActiva ? $factura->numero_factura : '' }}"
                                    placeholder="{{ $factura?->anulada ? 'Se asignará el siguiente correlativo' : 'Se asignará al generar' }}"
                                    readonly
                                    class="block w-full rounded-md border-zinc-300 bg-zinc-100 text-sm text-zinc-700 shadow-sm dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-300"
                                >
                            </div>

                            <div>
                                <label for="fecha_inicio" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Fecha de inicio</label>
                                <input
                                    id="fecha_inicio"
                                    type="date"
                                    wire:model="fecha_inicio"
                                    required
                                    @disabled($facturaActiva)
                                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100"
                                >
                                @error('fecha_inicio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="gerencia" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Gerencia</label>
                                <select
                                    id="gerencia"
                                    wire:model="gerencia"
                                    required
                                    @disabled($facturaActiva)
                                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100"
                                >
                                    <option value="">Selecciona una gerencia</option>
                                    @foreach ($gerencias as $item)
                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('gerencia') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="cliente" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Cliente</label>
                                <select
                                    id="cliente"
                                    wire:model="cliente"
                                    required
                                    @disabled($facturaActiva)
                                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100"
                                >
                                    <option value="">Selecciona un cliente</option>
                                    @foreach ($clientes as $item)
                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('cliente') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="observaciones" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Observaciones</label>
                                <textarea
                                    id="observaciones"
                                    wire:model="observaciones"
                                    rows="3"
                                    maxlength="2000"
                                    @disabled($facturaActiva)
                                    class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 dark:placeholder-zinc-400"
                                ></textarea>
                                @error('observaciones') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            @if ($factura)
                                <a
                                    href="{{ route('facturas.pdf', $factura) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-md border border-blue-600 px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40"
                                >
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                    Ver factura
                                </a>
                            @endif

                            @unless ($facturaActiva)
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    wire:target="generarFactura"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 dark:focus:ring-offset-zinc-800"
                                >
                                    <span wire:loading.remove wire:target="generarFactura"><i class="fas fa-file-invoice mr-2"></i>Generar Factura</span>
                                    <span wire:loading wire:target="generarFactura">Generando PDF...</span>
                                </button>
                            @endunless
                        </form>
                    </aside>
                </div>

                @php
                    $documentos = [
                        'Nominación' => $cargamento->nominacion,
                        'Documento de embarque' => $cargamento->embarque,
                        'Cantidad' => $cargamento->cantidad,
                        'Calidad' => $cargamento->calidad,
                        'Hoja de tiempo' => $cargamento->hoja_tiempo,
                        'Acta' => $cargamento->acta,
                        'Ullage inicial' => $cargamento->ullage_inicial,
                        'Ullage final' => $cargamento->ullage_final,
                    ];
                    $documentosDisponibles = array_filter($documentos);
                @endphp

                @if ($documentosDisponibles)
                    <div class="border-t border-zinc-200 pt-6 dark:border-zinc-700">
                        <h3 class="mb-4 text-base font-semibold text-zinc-900 dark:text-zinc-100">Documentos y datos asociados</h3>
                        <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($documentosDisponibles as $nombre => $archivo)
                                <li>
                                    <a
                                        href="{{ asset('storage/' . $archivo) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-medium text-blue-700 underline decoration-blue-300 underline-offset-2 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                    >{{ $nombre }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="border-t border-zinc-200 pt-6 dark:border-zinc-700">
                    <h3 class="mb-4 text-base font-semibold text-zinc-900 dark:text-zinc-100">Parcelas ({{ $cargamento->parcelas->count() }})</h3>
                    @if ($cargamento->parcelas->isEmpty())
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Este embarque no tiene parcelas registradas.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
                                        <th class="px-3 py-3">Producto</th>
                                        <th class="px-3 py-3">Volumen</th>
                                        <th class="px-3 py-3">Determinación</th>
                                        <th class="px-3 py-3">TOV</th>
                                        <th class="px-3 py-3">GOV</th>
                                        <th class="px-3 py-3">GSV</th>
                                        <th class="px-3 py-3">NSV</th>
                                        <th class="px-3 py-3">TCV</th>
                                        <th class="px-3 py-3">Temp.</th>
                                        <th class="px-3 py-3">API</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-100 text-zinc-700 dark:divide-zinc-700 dark:text-zinc-300">
                                    @foreach ($cargamento->parcelas as $parcela)
                                        <tr>
                                            <td class="whitespace-nowrap px-3 py-3 font-medium">{{ $parcela->producto?->nombre ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->volumen ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->cantidad_determinada ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->TOV ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->GOV ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->GSV ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->NSV ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->TCV ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->temp ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-3 py-3">{{ $parcela->API ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
</div>
