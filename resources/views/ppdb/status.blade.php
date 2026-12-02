@extends('layouts.public')

@section('meta_title', 'Cek Status Pendaftaran — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Pantau status pendaftaran PPDB ' . setting('site_name', config('app.name')) . ' dengan NISN, nomor pendaftaran, dan tanggal lahir.')

@section('content')
    <x-page-header title="Cek Status Pendaftaran" subtitle="Pantau hasil seleksi penerimaan peserta didik baru." />

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('ppdb.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800">
            <span aria-hidden="true">&larr;</span> Kembali ke halaman PPDB
        </a>

        <div class="card mt-4 p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-gray-900">Masukkan data pendaftaran</h2>
            <p class="mt-2 text-sm leading-relaxed text-gray-600">
                Ketiga data harus sama persis dengan yang Anda isi saat mendaftar.
            </p>

            @if (! $period)
                <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm font-medium text-red-700">
                    Pendaftaran PPDB sedang ditutup. Hubungi panitia untuk informasi lebih lanjut.
                </div>
            @endif

            <form method="GET" action="{{ route('ppdb.status') }}#hasil" class="mt-6 space-y-4">
                <div>
                    <label class="label" for="nisn">NISN <span class="text-red-500">*</span></label>
                    <input type="text" id="nisn" name="nisn" inputmode="numeric" maxlength="10" autocomplete="off" required
                           value="{{ request('nisn') }}" class="input" placeholder="10 digit NISN">
                </div>
                <div>
                    <label class="label" for="no_pendaftaran">Nomor Pendaftaran <span class="text-red-500">*</span></label>
                    <input type="text" id="no_pendaftaran" name="no_pendaftaran" autocomplete="off" required
                           value="{{ request('no_pendaftaran') }}" class="input" placeholder="PPDB20260001">
                </div>
                <div>
                    <label class="label" for="tgl_lahir">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir" required
                           value="{{ request('tgl_lahir') }}" class="input">
                </div>

                <button type="submit" class="btn-primary w-full sm:w-auto">Cek Status</button>
            </form>

            <p class="mt-4 text-sm text-gray-500">
                Lupa nomor pendaftaran?
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '')) }}" target="_blank" rel="noopener"
                   class="font-semibold text-brand-700 hover:text-brand-800">Hubungi panitia PPDB</a>.
            </p>
        </div>

        <div id="hasil" class="scroll-mt-32">
            @if ($error)
                <div class="mt-6 rounded-xl bg-red-50 p-5 text-sm text-red-800" role="alert">
                    {{ $error }}
                </div>
            @endif

            @if ($result)
                @php
                    $colors = [
                        'baru' => 'bg-amber-100 text-amber-700',
                        'diterima' => 'bg-green-100 text-green-700',
                        'ditolak' => 'bg-red-100 text-red-700',
                    ];
                @endphp

                <div class="card mt-6 p-6 sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-400">Nama Pendaftar</p>
                            <h2 class="mt-1 text-xl font-extrabold text-gray-900">{{ $result->nama }}</h2>
                            <p class="mt-1 font-mono text-sm text-gray-500">{{ $result->no_pendaftaran }}</p>
                        </div>
                        <span class="badge {{ $colors[$result->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($result->status) }}
                        </span>
                    </div>

                    <dl class="mt-6 grid gap-4 border-t border-gray-100 pt-5 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">NISN</dt>
                            <dd class="mt-0.5 font-semibold text-gray-800">{{ $result->nisn }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Gelombang</dt>
                            <dd class="mt-0.5 font-semibold text-gray-800">{{ $result->period?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Tanggal Daftar</dt>
                            <dd class="mt-0.5 font-semibold text-gray-800">{{ tanggal_id($result->created_at, true) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Asal Sekolah</dt>
                            <dd class="mt-0.5 font-semibold text-gray-800">{{ $result->asal_sekolah }}</dd>
                        </div>
                    </dl>

                    @if ($result->catatan)
                        <div class="mt-5 rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Catatan Panitia</p>
                            <p class="mt-1">{{ $result->catatan }}</p>
                        </div>
                    @endif

                    <p class="mt-6 text-xs text-gray-500">
                        Ada data yang perlu diperbaiki? Hubungi panitia PPDB, jangan mendaftar ulang dengan NISN yang sama.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
