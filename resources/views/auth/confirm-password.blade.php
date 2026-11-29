<x-guest-layout>
    <h2 class="text-2xl font-bold text-gray-900">Konfirmasi Kata Sandi</h2>
    <p class="mt-1 text-sm text-gray-500">Area ini dilindungi. Silakan masukkan kata sandi Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            Konfirmasi
        </x-primary-button>
    </form>
</x-guest-layout>
