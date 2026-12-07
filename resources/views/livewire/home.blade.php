<div class="flex w-full flex-col items-center gap-6 p-6">
  <div class="w-full max-w-lg rounded-r-xl border border-l-4 border-amber-500 bg-amber-50 p-6 shadow-sm dark:border-amber-900/30 dark:bg-amber-950/20">
    <div class="flex items-start gap-4">
      <div class="flex-shrink-0 text-amber-600 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/40 p-2 rounded-lg">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      
      <div class="space-y-2">
        <h3 class="text-lg font-bold text-amber-900 dark:text-amber-300 tracking-wide">
          Aviso para los Usuarios
        </h3>
        <p class="text-sm text-amber-800 dark:text-amber-400/90 leading-relaxed">
          El sistema <span class="font-bold text-amber-950 dark:text-amber-200">SARF</span> se encuentra en fase de desarrollo y puede presentar errores o comportamientos inesperados.
        </p>
        <div class="pt-3 border-t border-amber-200/60 dark:border-amber-900/40">
          <p class="text-xs text-amber-700/90 dark:text-amber-500 italic flex items-center gap-1.5">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-450"></span>
            Agradecemos que reportes cualquier problema para mejorar tu experiencia de uso.
          </p>
        </div>
      </div>
    </div>
  </div>

  <form wire:submit="enviar" class="w-full max-w-lg space-y-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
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