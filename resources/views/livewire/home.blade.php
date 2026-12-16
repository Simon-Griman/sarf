<div class="w-full p-4 sm:p-6">
  <div class="mx-auto grid w-full max-w-6xl gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,0.85fr)] lg:items-stretch">
    <div class="min-w-0 space-y-6">
      <div class="w-full rounded-r-xl border border-l-4 border-amber-500 bg-amber-50 p-6 shadow-sm dark:border-amber-900/30 dark:bg-amber-950/20">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0 rounded-lg bg-amber-100 p-2 text-amber-600 dark:bg-amber-900/40 dark:text-amber-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>

          <div class="space-y-2">
            <h3 class="text-lg font-bold tracking-wide text-amber-900 dark:text-amber-300">
              Aviso para los Usuarios
            </h3>
            <p class="text-sm leading-relaxed text-amber-800 dark:text-amber-400/90">
              El sistema <span class="font-bold text-amber-950 dark:text-amber-200">SARF</span> se encuentra en fase de desarrollo y puede presentar errores o comportamientos inesperados.
            </p>
            <div class="border-t border-amber-200/60 pt-3 dark:border-amber-900/40">
              <p class="flex items-center gap-1.5 text-xs italic text-amber-700/90 dark:text-amber-500">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                Agradecemos que reportes cualquier problema para mejorar tu experiencia de uso.
              </p>
            </div>
          </div>
        </div>
      </div>

      <form wire:submit="enviar" class="w-full space-y-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <div>
          <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Reportes y recomendaciones</h3>
          <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Cuéntanos qué podemos corregir o mejorar.</p>
        </div>

        <div>
          <label for="tipo" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Tipo de aporte</label>
          <select id="tipo" wire:model="tipo" class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100">
            <option value="bug">Reporte de bug</option>
            <option value="recomendacion">Recomendación</option>
          </select>
          @error('tipo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="descripcion" class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Descripción</label>
          <textarea id="descripcion" wire:model="descripcion" rows="4" maxlength="2000" placeholder="Describe el problema o tu recomendación..." class="block w-full rounded-md border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 dark:placeholder-zinc-400"></textarea>
          @error('descripcion') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
          <button type="submit" wire:loading.attr="disabled" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-60 dark:focus:ring-offset-zinc-800">
            <span wire:loading.remove wire:target="enviar">Enviar aporte</span>
            <span wire:loading wire:target="enviar">Enviando...</span>
          </button>
        </div>
      </form>
    </div>

    <aside class="lg:sticky lg:top-6">
      <div class="overflow-hidden rounded-lg border border-blue-200 bg-white shadow-sm dark:border-blue-900/50 dark:bg-zinc-800">
        <div class="border-b border-blue-100 bg-blue-50 px-6 py-5 dark:border-blue-900/40 dark:bg-blue-950/30">
          <div class="flex items-center justify-between gap-4">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">Novedades del sistema</p>
              <h2 class="mt-1 text-xl font-bold text-zinc-900 dark:text-zinc-100">Versión 1.2.0</h2>
            </div>
            <span class="rounded-full bg-blue-600 px-3 py-1 text-xs font-bold text-white">Actual</span>
          </div>
        </div>

        <ol class="h-[26rem] overflow-y-auto custom-scrollbar divide-y divide-zinc-100 dark:divide-zinc-700 lg:h-[30rem]">
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Actualización a la versión 1.2.0</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">El sistema se actualizó a la versión 1.2.0.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Selector de módulos en modal</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Se mejoró el cambio entre módulos con un modal integrado a la navegación.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Novedades del sistema</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Se añadió este espacio para informar sobre las actualizaciones y mejoras del sistema.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Activación de la versión 1.1.1</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Actualización del sistema a la versión 1.1.1.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Notificaciones internas</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Nuevo módulo para enviar y consultar notificaciones dentro del sistema.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Nueva sección SAF</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Se creó el componente SAF y se integró a la navegación principal.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Gestión de usuarios</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Se mejoró la edición de usuarios y se agregó la opción para eliminar la autenticación de dos factores.</p>
              </div>
            </div>
          </li>
          <li class="px-6 py-4">
            <div class="flex items-start gap-3">
              <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-blue-500"></span>
              <div>
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Autenticación de dos factores</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Nuevo flujo de 2FA con configuración en el perfil y verificación al iniciar sesión.</p>
              </div>
            </div>
          </li>
        </ol>
      </div>
    </aside>
  </div>
</div>