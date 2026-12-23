<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google" content="notranslate">

    <title>{{ $title ?? '' }} | {{ config('app.name') }}</title>

    <!--Estilos-->
    @livewireStyles

    <!-- Scripts -->
    @livewireScripts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-zinc-900 dark:text-gray-100 transition-colors duration-300">
    <div class="flex h-screen overflow-hidden"> 
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-zinc-800 border-r dark:border-zinc-700 shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 h-screen flex flex-col">
    
            <div class="flex w-64 items-center justify-between px-4 py-6 flex-shrink-0 border border-gray-100 dark:border-zinc-700 mx-auto mb-2">
                <div x-data="{ systemsOpen: false }"
                     @keydown.escape.window="systemsOpen = false"
                     class="mx-auto w-full text-center">
                    <button type="button"
                            @click="systemsOpen = true"
                            class="block w-full border-0 text-[24px] font-bold leading-tight focus:outline-none"
                            aria-label="Abrir menú de sistemas"
                            :aria-expanded="systemsOpen">
                        @if ($systemName === 'CONFIGURACION')
                            <span class="text-yellow-400 dark:text-yellow-500">Configur</span><span class="text-blue-500 dark:text-blue-600">ación</span>
                        @elseif ($systemName === 'SEGURIDAD')
                            <span class="text-yellow-400 dark:text-yellow-500">Segur</span><span class="text-blue-500 dark:text-blue-600">idad</span>
                        @elseif ($systemName === 'SAF')
                            <span class="text-yellow-400 dark:text-yellow-500">S</span><span class="text-blue-500 dark:text-blue-600">A</span><span class="text-red-500 dark:text-red-600">F</span>
                        @else
                            <span class="text-yellow-400 dark:text-yellow-500">S</span><span class="text-blue-500 dark:text-blue-600">AR</span><span class="text-red-500 dark:text-red-600">F</span>
                        @endif
                    </button>
                    <span class="mt-1 block text-xs font-normal leading-none text-gray-500 dark:text-zinc-400">Versión 1.2.0</span>

                    <div x-show="systemsOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4"
                         style="display: none;"
                         role="dialog"
                         aria-modal="true"
                         aria-labelledby="systems-menu-title"
                         @click.self="systemsOpen = false">
                        <div class="w-full max-w-sm rounded-2xl bg-white p-5 text-left shadow-2xl dark:bg-zinc-800"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95">
                            <div class="mb-4 flex items-center justify-between">
                                <h2 id="systems-menu-title" class="text-lg font-semibold text-gray-900 dark:text-white">Sistemas</h2>
                                <button type="button"
                                        @click="systemsOpen = false"
                                        class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-zinc-300 dark:hover:bg-zinc-700"
                                        aria-label="Cerrar menú">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <nav class="space-y-2">
                                <a href="{{ route('home') }}"
                                   class="flex items-center rounded-lg border px-4 py-3 transition-colors {{ $systemName === 'SARF' ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-300' : 'border-gray-200 text-gray-700 hover:border-blue-400 hover:bg-blue-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-blue-500 dark:hover:bg-zinc-700' }}">
                                    <i class="fas fa-chart-line mr-3 {{ $systemName === 'SARF' ? 'text-blue-500' : 'text-gray-500 dark:text-zinc-400' }}"></i>
                                    <span class="font-medium">SARF</span>
                                </a>
                                <a href="{{ route('saf') }}"
                                   class="flex items-center rounded-lg border px-4 py-3 transition-colors {{ $systemName === 'SAF' ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-300' : 'border-gray-200 text-gray-700 hover:border-blue-400 hover:bg-blue-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-blue-500 dark:hover:bg-zinc-700' }}">
                                    <i class="fas fa-table-columns mr-3 {{ $systemName === 'SAF' ? 'text-blue-500' : 'text-gray-500 dark:text-zinc-400' }}"></i>
                                    <span class="font-medium">SAF</span>
                                </a>
                                @if (auth()->user()->hasAnyRole(['admin', 'super-admin']))
                                    <a href="{{ route('users.index') }}"
                                       class="flex items-center rounded-lg border px-4 py-3 transition-colors {{ $systemName === 'CONFIGURACION' ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-300' : 'border-gray-200 text-gray-700 hover:border-blue-400 hover:bg-blue-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-blue-500 dark:hover:bg-zinc-700' }}">
                                        <i class="fas fa-cog mr-3 {{ $systemName === 'CONFIGURACION' ? 'text-blue-500' : 'text-gray-500 dark:text-zinc-400' }}"></i>
                                        <span class="font-medium">Configuración</span>
                                    </a>
                                    <a href="{{ route('roles.index') }}"
                                       class="flex items-center rounded-lg border px-4 py-3 transition-colors {{ $systemName === 'SEGURIDAD' ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-300' : 'border-gray-200 text-gray-700 hover:border-blue-400 hover:bg-blue-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-blue-500 dark:hover:bg-zinc-700' }}">
                                        <i class="fas fa-shield-halved mr-3 {{ $systemName === 'SEGURIDAD' ? 'text-blue-500' : 'text-gray-500 dark:text-zinc-400' }}"></i>
                                        <span class="font-medium">Seguridad</span>
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </div>
                </div>
                <button id="close-sidebar" class="lg:hidden text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            @if ($systemName === 'SAF')
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('saf') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('saf') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-home mr-3"></i> Inicio
                </a>
                <a href="{{ route('saf.buscar-embarque') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('saf.buscar-embarque') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-ship mr-3"></i> Generar Factura
                </a>
                <a href="{{ route('saf.buscar-facturas') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('saf.buscar-facturas') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-file-invoice-dollar mr-3"></i> Buscar Facturas
                </a>
            </nav>
            @elseif ($systemName === 'CONFIGURACION')
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                @can('users.index')
                <a href="{{ route('users.index') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('users.*') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-users mr-3"></i> Usuarios
                </a>
                @endcan

                @can('notifications.send')
                <a href="{{ route('notifications.send') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('notifications.send') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-bell mr-3"></i> Notificaciones
                </a>
                @endcan

                @can('cintillos.index')
                <a href="{{ route('cintillos') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('cintillos') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-flag mr-3"></i> Cintillos
                </a>
                @endcan

                @can('terminal.origen')
                <a href="{{ route('origen') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('origen') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-flag mr-3"></i> Terminal Origen
                </a>
                @endcan

                @can('terminal.destino')
                <a href="{{ route('destino') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('destino') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-flag mr-3"></i> Terminal Destino
                </a>
                @endcan

                @can('producto')
                <a href="{{ route('producto') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('producto') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-oil-well mr-3"></i> Productos
                </a>
                @endcan

                @can('clientes.index')
                <a href="{{ route('clientes') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('clientes') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-users mr-3"></i> Clientes
                </a>
                @endcan

                @can('gerencias.index')
                <a href="{{ route('gerencias') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('gerencias') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-building mr-3"></i> Gerencias
                </a>
                @endcan

                @can('precios.index')
                <a href="{{ route('precios') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('precios') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-oil-well mr-3"></i> Barriles
                </a>
                @endcan

                @can('validaciones')
                <a href="{{ route('validaciones') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('validaciones') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-check mr-3"></i> Validaciones
                </a>
                @endcan
            </nav>
            @elseif ($systemName === 'SEGURIDAD')
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                @can('roles.index')
                <a href="{{ route('roles.index') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('roles.*') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-unlock mr-3"></i> Roles
                </a>
                @endcan

                @can('reset-pass')
                <a href="{{ route('reset-pass') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('reset-pass') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-key mr-3"></i> Resetear Clave
                </a>
                @endcan

                @if(auth()->user()->can('auditoria.sesiones') || auth()->user()->can('auditoria.creados') || auth()->user()->can('auditoria.editados') || auth()->user()->can('auditoria.eliminados'))
                <div x-data="{ open: {{ request()->routeIs('sesiones', 'creados', 'editados', 'eliminados') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between p-2 rounded-lg transition-colors duration-200 text-gray-600 dark:text-zinc-400 hover:bg-gray-100 dark:hover:bg-zinc-700"
                        :class="open ? 'bg-gray-200 dark:bg-zinc-700 text-gray-900 dark:text-zinc-100' : ''">
                        <span class="flex items-center">
                            <i class="fas fa-eye w-5 h-5 mr-3"></i>
                            <span>Auditoría</span>
                        </span>
                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse.duration.700ms class="mt-1 ml-4 border-l border-gray-200 dark:border-zinc-700 space-y-1">
                        @can('auditoria.sesiones')
                        <a href="{{ route('sesiones') }}" class="p-2 pl-6 text-sm rounded-lg transition-all flex items-center dark:text-gray-400 {{ request()->routeIs('sesiones') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                            <i class="far fa-circle text-[8px] mr-3"></i> Sesiones
                        </a>
                        @endcan
                        @can('auditoria.creados')
                        <a href="{{ route('creados') }}" class="p-2 pl-6 text-sm rounded-lg transition-all flex items-center dark:text-gray-400 {{ request()->routeIs('creados') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                            <i class="far fa-circle text-[8px] mr-3"></i> Registros Añadidos
                        </a>
                        @endcan
                        @can('auditoria.editados')
                        <a href="{{ route('editados') }}" class="p-2 pl-6 text-sm rounded-lg transition-all flex items-center dark:text-gray-400 {{ request()->routeIs('editados') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                            <i class="far fa-circle text-[8px] mr-3"></i> Registros Editados
                        </a>
                        @endcan
                        @can('auditoria.eliminados')
                        <a href="{{ route('eliminados') }}" class="p-2 pl-6 text-sm rounded-lg transition-all flex items-center dark:text-gray-400 {{ request()->routeIs('eliminados') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                            <i class="far fa-circle text-[8px] mr-3"></i> Registros Borrados
                        </a>
                        @endcan
                    </div>
                </div>
                @endif
            </nav>
            @elseif ($showSidebar)
            <nav x-data="{}" class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('home') }}" @keydown.window="if ($event.key.toLowerCase() === 'i' && !$event.target.closest('input, textarea, select')) { window.location.href = '{{ route('home') }}' }" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('home') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-home mr-3"></i> Inicio
                </a>

                <a href="{{ route('foros.index') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('foros.*') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-comment-alt mr-3"></i> Solicitudes
                </a>

                @can('resumen.index')
                <a href="{{ route('resumen.index') }}" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('resumen.*') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-ship mr-3"></i> Resumen
                </a>
                @endcan

                @can('ruta.index')
                <a href="{{ route('ruta') }}" @keydown.window="if ($event.key.toLowerCase() === 'r' && !$event.target.closest('input, textarea, select')) { window.location.href = '{{ route('ruta') }}' }" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('ruta') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-route mr-3"></i> Rutas
                </a>
                @endcan
                

                @can('cargamento.index')
                <a href="{{ route('cargamento.index') }}" @keydown.window="if ($event.key.toLowerCase() === 'c' && !$event.target.closest('input, textarea, select')) { window.location.href = '{{ route('cargamento.index') }}' }" class="flex items-center p-2 rounded-lg dark:text-gray-400 {{ request()->routeIs('cargamento.*') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700' }}">
                    <i class="fas fa-ship mr-3"></i> Cargamentos
                </a>
                @endcan

            </nav>
            @endif
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow-sm px-2 flex justify-between items-center dark:bg-zinc-800 transition-colors duration-300 h-[85px]">

                <button id="open-sidebar" class="lg:hidden text-gray-600 dark:text-gray-300">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <div class="flex-1 mx-4 h-full flex items-center justify-center overflow-hidden">
                    @if (isset($cintilloClaro) && $cintilloClaro)
                    <img src="{{ asset('storage/' . $cintilloClaro) }}" 
                        alt="Cintillo Institucional" 
                        class="max-h-full w-auto object-contain block dark:hidden rounded-xl transition-all duration-300">
                    @else
                    <img src="{{ asset('storage/images/cintillos/Cintillo_claro.jpg') }}" 
                        alt="Cintillo Institucional" 
                        class="max-h-full w-auto object-contain block dark:hidden rounded-xl transition-all duration-300">
                    @endif

                    @if (isset($cintilloOscuro) && $cintilloOscuro)
                    <img src="{{ asset('storage/' . $cintilloOscuro) }}" 
                        alt="Cintillo Institucional" 
                        class="max-h-full w-auto object-contain hidden dark:block rounded-xl transition-all duration-300">
                    @else
                    <img src="{{ asset('storage/images/cintillos/Cintillo_oscuro.jpg') }}" 
                        alt="Cintillo Institucional" 
                        class="max-h-full w-auto object-contain hidden dark:block rounded-xl transition-all duration-300">
                    @endif
                </div>

                <div class="flex items-center space-x-4 ml-auto">

                    <div class="relative" data-notifications data-user-id="{{ auth()->id() }}" data-endpoint="{{ route('notifications.index') }}">
                        <button type="button" data-notification-toggle aria-expanded="false" aria-label="Notificaciones" class="relative p-2 rounded-lg bg-gray-100 dark:bg-zinc-700 text-gray-600 dark:text-zinc-200 hover:ring-2 hover:ring-gray-200 dark:hover:ring-zinc-600 transition-all">
                            <i class="fas fa-bell" aria-hidden="true"></i>
                            <span data-notification-count class="hidden absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-red-600 text-white text-[11px] leading-5 text-center">0</span>
                        </button>
                        <section data-notification-panel hidden class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-lg shadow-xl bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 z-50 overflow-hidden">
                            <header class="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-zinc-700">
                                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Notificaciones</h2>
                                <button type="button" data-notification-read-all class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Marcar todas leídas</button>
                            </header>
                            <ul data-notification-list class="max-h-96 overflow-y-auto custom-scrollbar divide-y divide-gray-100 dark:divide-zinc-700" aria-live="polite"></ul>
                        </section>
                    </div>
                    
                    <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-zinc-700 text-gray-600 dark:text-yellow-400 focus:outline-none hover:ring-2 hover:ring-gray-200 dark:hover:ring-zinc-600 transition-all">
                        <i id="theme-toggle-light-icon" class="fas fa-sun hidden"></i>
                        <i id="theme-toggle-dark-icon" class="fas fa-moon"></i>
                    </button>

                    <div class="h-6 w-px bg-gray-200 dark:bg-zinc-700"></div>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 text-sm font-medium text-gray-700 dark:text-zinc-200 hover:opacity-80 transition-all focus:outline-none">
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-64 rounded-xl shadow-lg py-2 bg-white dark:bg-zinc-800 border border-gray-100 dark:border-zinc-700 z-50"
                            style="display: none;">
                            
                            <div class="px-4 py-3 border-b border-gray-100 dark:border-zinc-700">
                                <p class="text-xs text-gray-500 dark:text-zinc-400 font-semibold uppercase tracking-wider">Perfil de Usuario</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-zinc-400 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors {{ request()->routeIs('profile.edit') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700 dark:text-zinc-300' }}">
                                    <i class="fas fa-user-circle mr-3 text-gray-400"></i> Mi Cuenta
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors {{ request()->routeIs('profile.index') ? 'bg-blue-500 text-white dark:text-white' : 'text-gray-600 hover:bg-blue-50 dark:hover:bg-zinc-700 dark:text-zinc-300' }}">
                                    <i class="fas fa-cog mr-3 text-gray-400"></i> Configuración
                                </a>
                            </div>

                            <div class="border-t border-gray-100 dark:border-zinc-700 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <i class="fas fa-sign-out-alt mr-3"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="p-6 overflow-auto custom-scrollbar">
                {{ $slot }}
            </section>
        </main>

        <div id="sidebar-overlay" class="fixed inset-0 bg-black opacity-50 z-40 hidden lg:hidden"></div>
    </div>
</body>
</html>
