<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Autenticación en dos pasos
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Proteja su cuenta solicitando un código temporal además de la contraseña.
        </p>
    </header>

    @if ($user->two_factor_enabled)
        <div class="mt-6 space-y-4">
            <p class="text-sm font-medium text-green-700 dark:text-green-400">
                La autenticación en dos pasos está activada.
            </p>

            <form method="post" action="{{ route('two-factor.disable') }}" class="space-y-4">
                @csrf
                @method('delete')
                <div>
                    <x-input-label for="disable_two_factor_password" value="Contraseña actual" />
                    <x-text-input id="disable_two_factor_password" name="password" type="password"
                        class="mt-1 block w-full" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <x-danger-button>Desactivar autenticación en dos pasos</x-danger-button>
            </form>
        </div>
    @elseif ($pendingTwoFactorSecret)
        <div class="mt-6 space-y-5">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Escanee este código con una aplicación autenticadora y escriba el código generado para confirmar.
            </p>

            <img src="data:image/png;base64,{{ $twoFactorQrCode }}" alt="Código QR de autenticación"
                class="h-56 w-56 rounded-md border border-gray-200 dark:border-zinc-700 bg-white p-2">

            <p class="break-all text-xs text-gray-500 dark:text-gray-400">
                Clave manual: <strong>{{ $pendingTwoFactorSecret }}</strong>
            </p>

            <form method="post" action="{{ route('two-factor.confirm') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="two_factor_code" value="Código de 6 dígitos" />
                    <x-text-input id="two_factor_code" name="code" type="text"
                        inputmode="numeric" maxlength="6" class="mt-1 block w-full"
                        required autocomplete="one-time-code" />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>
                <div class="flex items-center gap-3">
                    <x-primary-button>Confirmar</x-primary-button>
                </div>
            </form>

            <form method="post" action="{{ route('two-factor.cancel') }}" class="mt-3">
                @csrf
                <x-secondary-button type="submit">Cancelar</x-secondary-button>
            </form>
        </div>
    @else
        <form method="post" action="{{ route('two-factor.enable') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <x-input-label for="enable_two_factor_password" value="Contraseña actual" />
                <x-text-input id="enable_two_factor_password" name="password" type="password"
                    class="mt-1 block w-full" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <x-primary-button>Activar autenticación en dos pasos</x-primary-button>
        </form>
    @endif

    @if (session('status') === 'two-factor-enabled')
        <p class="mt-4 text-sm text-green-700 dark:text-green-400">
            La autenticación en dos pasos fue activada.
        </p>
    @elseif (session('status') === 'two-factor-disabled')
        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
            La autenticación en dos pasos fue desactivada.
        </p>
    @endif
</section>
