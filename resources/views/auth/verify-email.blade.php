<x-guest-layout>
    <h2 class="text-2xl font-bold text-gray-900">Verifikasi Email</h2>
    <p class="mt-2 text-sm text-gray-500">
        Terima kasih telah mendaftar. Sebelum melanjutkan, silakan verifikasi alamat email Anda melalui tautan yang telah kami kirimkan.
        Jika belum menerima email, kami dapat mengirimkan ulang.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-lg bg-green-50 p-3 text-sm font-medium text-green-700">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Kirim Ulang Email Verifikasi</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
        </form>
    </div>
</x-guest-layout>
