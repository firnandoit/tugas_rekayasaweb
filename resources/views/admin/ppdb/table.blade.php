<div class="card overflow-hidden">
    <form data-table-search action="{{ route('admin.ppdb-registrations.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative w-full sm:w-auto">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NISN, no. daftar…" class="input w-full pl-9 sm:w-64">
        </div>
        <select name="status" class="input w-full sm:w-36">
            <option value="">Semua status</option>
            @foreach (['baru' => 'Baru', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="period_id" class="input w-full sm:w-44">
            <option value="">Semua periode</option>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(request('period_id') == $period->id)>{{ $period->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary w-full sm:w-auto">Terapkan</button>
        <span class="w-full text-right text-xs text-gray-400 sm:ml-auto sm:w-auto">{{ $registrations->total() }} pendaftar</span>
    </form>

    <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel pendaftar PPDB">
        <table class="table-admin table-admin--xwide">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td data-label="No. Daftar" class="font-mono text-xs font-semibold text-gray-700">{{ $registration->no_pendaftaran }}</td>
                        <td data-label="Nama" class="font-medium text-gray-800">{{ $registration->nama }}</td>
                        <td data-label="NISN">{{ $registration->nisn }}</td>
                        <td data-label="Periode" class="text-xs">{{ $registration->period?->name ?? '-' }}</td>
                        <td data-label="Status">
                            @php
                                $colors = ['baru' => 'bg-amber-100 text-amber-700', 'diterima' => 'bg-green-100 text-green-700', 'ditolak' => 'bg-red-100 text-red-700'];
                            @endphp
                            <span class="badge {{ $colors[$registration->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($registration->status) }}</span>
                        </td>
                        <td data-label="Tanggal" class="text-xs text-gray-500">{{ $registration->created_at?->format('d/m/Y') }}</td>
                        <td data-label="" class="text-right">
                            <div class="inline-flex items-center gap-1">
                                <button type="button" class="icon-btn icon-btn-brand" title="Detail"
                                    data-modal-url="{{ route('admin.ppdb-registrations.show', $registration) }}">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </button>
                                @can('ppdb.delete')
                                    <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                        data-delete-url="{{ route('admin.ppdb-registrations.destroy', $registration) }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td data-label="" colspan="7" class="py-12 text-center text-sm text-gray-400">Belum ada pendaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">{{ $registrations->links() }}</div>
</div>
