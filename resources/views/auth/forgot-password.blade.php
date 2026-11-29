<x-guest-layout>
    <h2 class="text-2xl font-bold text-gray-900">Lupa Kata Sandi</h2>
    <p class="mt-1 text-sm text-gray-500">Masukkan email Anda, kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            Kirim Tautan Reset
        </x-primary-button>

        <a href="{{ route('login') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700">Kembali ke halaman masuk</a>
    </form>
</x-guest-layout>
