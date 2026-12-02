@extends('layouts.public')

@section('meta_title', 'Pendaftaran Berhasil — ' . setting('site_name', config('app.name')))

@section('content')
    <x-page-header title="Pendaftaran Berhasil" subtitle="Simpan nomor pendaftaran Anda dengan baik." />

    <section class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="card p-6 text-center sm:p-10">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-600">
                <x-icon name="check" class="h-8 w-8" />
            </span>

            <h1 class="mt-5 text-2xl font-extrabold text-gray-900">Terima kasih, {{ $registration->nama }}!</h1>
            <p class="mt-2 text-sm text-gray-500">Pendaftaran Anda telah kami terima. Panitia akan memverifikasi berkas dalam beberapa hari kerja.</p>

            <div class="mt-6 rounded-xl bg-brand-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand-500">Nomor Pendaftaran</p>
                <p class="mt-1 font-mono text-2xl font-extrabold text-brand-800">{{ $registration->no_pendaftaran }}</p>
            </div>

            <dl class="mt-6 grid gap-3 text-left text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">NISN</dt>
                    <dd class="font-semibold text-gray-800">{{ $registration->nisn }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Periode</dt>
                    <dd class="font-semibold text-gray-800">{{ $registration->period?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Status</dt>
                    <dd><span class="badge bg-amber-100 text-amber-700">{{ ucfirst($registration->status) }}</span></dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Tanggal Daftar</dt>
                    <dd class="font-semibold text-gray-800">{{ tanggal_id($registration->created_at, true) }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('ppdb.index') }}" class="btn-secondary">Kembali ke Halaman PPDB</a>
                <button type="button" onclick="window.print()" class="btn-primary">Cetak Halaman</button>
            </div>

            <p class="mt-6 text-xs text-gray-400">
                Simpan nomor pendaftaran ini. Status dapat dicek kapan saja menggunakan NISN, nomor pendaftaran, dan tanggal lahir.
            </p>
        </div>
    </section>
@endsection
