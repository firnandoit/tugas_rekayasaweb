@extends('layouts.public')

@section('meta_title', 'PPDB — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Pendaftaran peserta didik baru ' . setting('site_name', config('app.name')) . ' secara online.')

@section('content')
    <x-page-header title="Penerimaan Peserta Didik Baru" :subtitle="setting('ppdb_title')" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="text-xl font-extrabold text-gray-900">{{ setting('ppdb_title', 'PPDB Online') }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ setting('ppdb_text') }}</p>

                    @if ($period)
                        <div class="mt-4 grid gap-3 rounded-xl bg-brand-50 p-4 text-sm sm:grid-cols-3">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-brand-500">Periode</p>
                                <p class="font-bold text-brand-800">{{ $period->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wide text-brand-500">Pendaftaran</p>
                                <p class="font-bold text-brand-800">{{ tanggal_id($period->start_date) }} — {{ tanggal_id($period->end_date) }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wide text-brand-500">Kuota</p>
                                <p class="font-bold text-brand-800">
                                    {{ $period->quota > 0 ? $period->quota . ' siswa' : 'Tidak dibatasi' }}
                                </p>
                                @if ($remaining !== null)
                                    <p class="mt-0.5 text-xs {{ $remaining === 0 ? 'font-semibold text-red-600' : 'text-brand-600' }}">
                                        {{ $remaining === 0 ? 'Kuota sudah penuh' : 'Sisa ' . $remaining . ' kuota' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm font-medium text-red-700">
                            Pendaftaran PPDB sedang ditutup. Silakan hubungi panitia untuk informasi lebih lanjut.
                        </div>
                    @endif
                </div>

                @if ($period)
                    <div class="card p-6">
                        <h3 class="font-bold text-gray-900">Langkah mendaftar</h3>
                        <ol class="mt-4 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                            @foreach ([
                                ['Siapkan berkas', 'Ijazah atau SKL dan kartu keluarga wajib. Akta kelahiran dan pas foto opsional. Format PDF/JPG/PNG, maksimal 2 MB per berkas.'],
                                ['Periksa NISN', 'Masukkan NISN di kolom di bawah. Kalau NISN sudah terdaftar, Anda tidak perlu mengisi formulir lagi.'],
                                ['Isi formulir', 'Lengkapi data siswa dan orang tua, unggah berkas, lalu kirim pendaftaran.'],
                                ['Simpan nomor', 'Nomor pendaftaran muncul setelah formulir terkirim. Gunakan nomor itu untuk memantau status.'],
                            ] as $step => [$stepTitle, $stepText])
                                <li class="flex gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">{{ $step + 1 }}</span>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $stepTitle }}</p>
                                        <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $stepText }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="card p-6"
                         x-data="{
                             url: '{{ route('ppdb.cek-nisn') }}',
                             loading: false,
                             error: null,
                             async check(rawNisn, box) {
                                 const digits = rawNisn.replace(/\D+/g, '');

                                 if (digits.length !== 10) {
                                     this.error = 'Masukkan NISN yang valid (10 angka).';
                                     box.innerHTML = '';
                                     return;
                                 }

                                 this.loading = true;
                                 this.error = null;

                                 try {
                                     const response = await fetch(this.url + '?nisn=' + digits, {
                                         headers: { Accept: 'application/json' },
                                     });
                                     const data = await response.json();

                                     if (! response.ok) {
                                         this.error = data.message || 'Pengecekan gagal. Coba lagi sebentar lagi.';
                                         box.innerHTML = '';
                                     } else {
                                         box.innerHTML = data.html;
                                     }
                                 } catch (e) {
                                     this.error = 'Tidak dapat menghubungi server. Periksa koneksi lalu coba lagi.';
                                     box.innerHTML = '';
                                 } finally {
                                     this.loading = false;
                                 }
                             },
                         }">
                        <h3 class="font-bold text-gray-900">Sudah pernah mendaftar?</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            Masukkan NISN untuk memeriksa apakah NISN sudah terdaftar di gelombang ini. Satu NISN hanya bisa mendaftar satu kali.
                        </p>

                        <form method="GET" action="{{ route('ppdb.index') }}"
                              @submit.prevent="check($refs.nisn.value, $refs.result)"
                              class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-center">
                            <label class="sr-only" for="cek_nisn">NISN</label>
                            <input type="text" id="cek_nisn" name="cek_nisn" x-ref="nisn" inputmode="numeric" maxlength="10"
                                   autocomplete="off" required
                                   value="{{ $nisnCheck['nisn'] ?? '' }}"
                                   class="input sm:max-w-xs" placeholder="10 digit NISN">
                            <button type="submit" class="btn-secondary whitespace-nowrap" :disabled="loading">
                                <span x-show="! loading">Cek NISN</span>
                                <span x-show="loading" x-cloak>Memeriksa…</span>
                            </button>
                        </form>

                        <p x-show="error" x-cloak x-text="error"
                           class="mt-3 rounded-lg bg-red-50 p-4 text-sm text-red-800"></p>

                        <div x-ref="result" aria-live="polite">
                            @if ($nisnCheck)
                                @include('ppdb.partials.nisn-result')
                            @endif
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700 ring-1 ring-red-100">
                        <p class="font-semibold">Periksa kembali isian Anda:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($period && $remaining === 0)
                    <div class="card p-6">
                        <h3 class="font-bold text-gray-900">Kuota gelombang ini sudah penuh</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Seluruh kuota {{ $period->name }} sudah terisi. Pendaftaran baru tidak dapat diterima
                            sampai panitia membuka gelombang berikutnya. Hubungi panitia untuk informasi jadwal
                            pembukaan gelombang selanjutnya.
                        </p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '')) }}" target="_blank" rel="noopener"
                           class="btn-secondary mt-4">Hubungi Panitia</a>
                    </div>
                @endif

                @if ($period && $remaining !== 0)
                    <form method="POST" action="{{ route('ppdb.store') }}" enctype="multipart/form-data" class="card p-6">
                        @csrf
                        <div class="pointer-events-none absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <h3 class="mb-4 font-bold text-gray-900">Formulir Pendaftaran</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="label" for="nama">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="input" required>
                            </div>
                            <div>
                                <label class="label" for="nisn">NISN <span class="text-red-500">*</span></label>
                                <input type="text" id="nisn" name="nisn" inputmode="numeric" maxlength="10" autocomplete="off"
                                       value="{{ old('nisn', $nisnCheck['nisn'] ?? '') }}" class="input" required
                                       aria-describedby="nisn-help">
                                <p id="nisn-help" class="mt-1 text-xs text-gray-500">10 angka, sama dengan yang tertera di ijazah. Satu NISN hanya bisa mendaftar satu kali per gelombang.</p>
                            </div>
                            <div>
                                <label class="label" for="jk">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select id="jk" name="jk" class="input" required>
                                    <option value="">Pilih…</option>
                                    <option value="L" @selected(old('jk') === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jk') === 'P')>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="label" for="tempat_lahir">Tempat Lahir <span class="text-red-500">*</span></label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="input" required>
                            </div>
                            <div>
                                <label class="label" for="tgl_lahir">Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}" class="input" required>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label" for="asal_sekolah">Asal Sekolah <span class="text-red-500">*</span></label>
                                <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" class="input" required>
                            </div>
                            <div>
                                <label class="label" for="nama_ortu">Nama Orang Tua / Wali <span class="text-red-500">*</span></label>
                                <input type="text" id="nama_ortu" name="nama_ortu" value="{{ old('nama_ortu') }}" class="input" required>
                            </div>
                            <div>
                                <label class="label" for="no_hp">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="input" required>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label" for="alamat">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea id="alamat" name="alamat" rows="3" class="input" required>{{ old('alamat') }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="label">Berkas Pendukung</p>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600" for="berkas_ijazah">Ijazah / SKL <span class="text-red-500">*</span></label>
                                        <input type="file" id="berkas_ijazah" name="berkas[ijazah]" accept=".pdf,.jpg,.jpeg,.png" class="input" required>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600" for="berkas_kk">Kartu Keluarga <span class="text-red-500">*</span></label>
                                        <input type="file" id="berkas_kk" name="berkas[kk]" accept=".pdf,.jpg,.jpeg,.png" class="input" required>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600" for="berkas_akta">Akta Kelahiran</label>
                                        <input type="file" id="berkas_akta" name="berkas[akta]" accept=".pdf,.jpg,.jpeg,.png" class="input">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600" for="berkas_foto">Pas Foto</label>
                                        <input type="file" id="berkas_foto" name="berkas[foto]" accept=".jpg,.jpeg,.png" class="input">
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-400">Format PDF/JPG/PNG, maksimal 2 MB per berkas.</p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="btn-primary">Kirim Pendaftaran</button>
                        </div>
                    </form>
                @endif
            </div>

            <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-5">
                    <h3 class="font-bold text-gray-900">Cek Status Pendaftaran</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Sudah mengirim formulir? Pantau status penerimaan dengan NISN, nomor pendaftaran, dan tanggal lahir.
                    </p>
                    <a href="{{ route('ppdb.status') }}" class="btn-secondary mt-4 w-full">Buka Cek Status</a>
                </div>

                <div class="rounded-xl bg-brand-700 p-5 text-white">
                    <h3 class="font-bold">Butuh bantuan?</h3>
                    <p class="mt-1 text-sm text-brand-100">Hubungi panitia PPDB pada jam kerja melalui WhatsApp resmi madrasah.</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '')) }}" target="_blank" rel="noopener"
                       class="btn mt-4 bg-white text-brand-800 hover:bg-brand-50">Chat Panitia</a>
                </div>
            </aside>
        </div>
    </section>
@endsection
