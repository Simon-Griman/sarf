<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Introduzca el código de 6 dígitos generado por su aplicación autenticadora.
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div>
            <x-input-label for="code" value="Código de autenticación" />
            <x-text-input id="code" class="block mt-1 w-full" type="text"
                name="code" inputmode="numeric" maxlength="6" required
                autofocus autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>Verificar</x-primary-button>
        </div>
    </form>
</x-guest-layout>
