@php use Illuminate\Support\Facades\Storage; @endphp

<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-2xl px-4">
        <form data-crud-form action="{{ route('admin.ppdb-registrations.update', $registration) }}" method="POST" class="card">
            @csrf
            @method('PUT')

            <div class="flex items-start justify-between border-b border-gray-100 px-6 py-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $registration->nama }}</h2>
                    <p class="font-mono text-sm text-gray-500">{{ $registration->no_pendaftaran }}</p>
                </div>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                @foreach ([
                    'NISN' => $registration->nisn,
                    'Jenis Kelamin' => $registration->jk === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tempat Lahir' => $registration->tempat_lahir,
                    'Tanggal Lahir' => $registration->tgl_lahir ? tanggal_id($registration->tgl_lahir) : '-',
                    'Asal Sekolah' => $registration->asal_sekolah,
                    'Nama Orang Tua' => $registration->nama_ortu,
                    'No. HP' => $registration->no_hp,
                    'Periode' => $registration->period?->name,
                    'Alamat' => $registration->alamat,
                ] as $label => $value)
                    <div class="{{ in_array($label, ['Alamat'], true) ? 'sm:col-span-2' : '' }}">
                        <p class="text-xs uppercase tracking-wide text-gray-400">{{ $label }}</p>
                        <p class="text-sm font-medium text-gray-800">{{ $value ?: '-' }}</p>
                    </div>
                @endforeach

                @if ($registration->berkas)
                    <div class="sm:col-span-2">
                        <p class="mb-1 text-xs uppercase tracking-wide text-gray-400">Berkas</p>
                        <ul class="space-y-1 text-sm">
                            @foreach ($registration->berkas as $key => $file)
                                <li>
                                    <a href="{{ Storage::disk('public')->url($file) }}" target="_blank" class="font-medium text-brand-700 underline">
                                        {{ ucfirst(str_replace('_', ' ', $key)) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="label" for="status">Status</label>
                    <select id="status" name="status" class="input">
                        @foreach (['baru' => 'Baru', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $value => $label)
                            <option value="{{ $value }}" @selected($registration->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="label" for="catatan">Catatan Panitia</label>
                    <textarea id="catatan" name="catatan" rows="3" class="input">{{ $registration->catatan }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
