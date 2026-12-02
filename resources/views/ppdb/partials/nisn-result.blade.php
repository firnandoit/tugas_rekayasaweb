<div class="mt-3">
    @if (! $nisnCheck['valid'])
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-800">
            Masukkan NISN yang valid (10 angka).
        </div>
    @elseif (! $nisnCheck['open'])
        <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
            Pendaftaran sedang ditutup, sehingga NISN belum bisa diperiksa. Hubungi panitia untuk informasi lebih lanjut.
        </div>
    @elseif ($nisnCheck['exists'])
        <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-semibold">NISN {{ $nisnCheck['nisn'] }} sudah terdaftar.</p>
            <p class="mt-1">
                Satu NISN hanya bisa mendaftar satu kali per gelombang.
                <a href="{{ route('ppdb.status') }}" class="font-semibold underline">Cek status pendaftaran</a>
                dengan NISN, nomor pendaftaran, dan tanggal lahir.
                Jika NISN ini bukan milik Anda, hubungi panitia.
            </p>
        </div>
    @else
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-900">
            <p class="font-semibold">NISN {{ $nisnCheck['nisn'] }} belum terdaftar.</p>
            <p class="mt-1">Silakan lanjutkan mengisi formulir di bawah.</p>
        </div>
    @endif
</div>
