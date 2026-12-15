<div class="mx-auto max-w-5xl space-y-6 p-4">
    <div>
        <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Enviar notificaciones</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Envía avisos por el sistema integrado de notificaciones.</p>
    </div>

    <x-card>
        <form wire:submit="send" class="grid gap-6 md:grid-cols-2">
            <div class="space-y-5">
                <div>
                    <label class="mb-1 block text-sm font-medium">Destinatarios</label>
                    <select wire:model.live="recipientType" class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="all">Todos los usuarios</option>
                        <option value="role">Un rol</option>
                        <option value="users">Usuarios seleccionados</option>
                    </select>
                </div>

                @if ($recipientType === 'role')
                    <div>
                        <label class="mb-1 block text-sm font-medium">Rol</label>
                        <select wire:model="roleId" class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                            <option value="">Seleccionar rol</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('roleId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                @endif

                @if ($recipientType === 'users')
                    <div>
                        <label class="mb-1 block text-sm font-medium">Buscar usuarios</label>
                        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Nombre o correo"
                            class="mb-2 w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                        <div class="max-h-64 overflow-y-auto rounded-md border border-gray-200 p-2 dark:border-zinc-700">
                            @forelse ($users as $user)
                                <label wire:key="recipient-{{ $user->id }}" class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-zinc-700">
                                    <input type="checkbox" wire:model="selectedUserIds" value="{{ $user->id }}" class="rounded">
                                    <span>
                                        <span class="block text-sm font-medium">{{ $user->name }}</span>
                                        <span class="block text-xs text-zinc-500">{{ $user->email }}</span>
                                    </span>
                                </label>
                            @empty
                                <p class="p-2 text-sm text-zinc-500">No se encontraron usuarios.</p>
                            @endforelse
                        </div>
                        @error('selectedUserIds') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium">Título</label>
                    <input type="text" wire:model="title" maxlength="120"
                        class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                    @error('title') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Mensaje</label>
                    <textarea wire:model="message" rows="5" maxlength="1000"
                        class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900"></textarea>
                    @error('message') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Enlace opcional</label>
                    <input type="url" wire:model="url" placeholder="https://ejemplo.com"
                        class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                    @error('url') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Tipo</label>
                    <select wire:model="icon" class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="info">Informativa</option>
                        <option value="success">Éxito</option>
                        <option value="warning">Advertencia</option>
                        <option value="error">Error</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        <span wire:loading.remove>Enviar notificación</span>
                        <span wire:loading>Enviando...</span>
                    </button>
                </div>
            </div>
        </form>
    </x-card>
</div>
