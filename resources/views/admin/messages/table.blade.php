<div class="card overflow-hidden">
    <form data-table-search action="{{ route('admin.messages.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative w-full sm:w-auto">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pengirim atau subjek…" class="input w-full pl-9 sm:w-64">
        </div>
        <select name="status" class="input w-full sm:w-40">
            <option value="">Semua status</option>
            <option value="unread" @selected(request('status') === 'unread')>Belum dibaca</option>
            <option value="read" @selected(request('status') === 'read')>Sudah dibaca</option>
        </select>
        <button type="submit" class="btn-secondary w-full sm:w-auto">Terapkan</button>
        <span class="w-full text-right text-xs text-gray-400 sm:ml-auto sm:w-auto">{{ $messages->total() }} pesan</span>
    </form>

    <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel pesan kontak">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Subjek</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr class="{{ $message->is_read ? '' : 'bg-brand-50/40' }}">
                        <td data-label="Pengirim">
                            <div class="min-w-0">
                                <p class="font-medium text-gray-800">{{ $message->name }}</p>
                                <p class="text-xs text-gray-400">{{ $message->email }}</p>
                            </div>
                        </td>
                        <td data-label="Subjek">{{ $message->subject }}</td>
                        <td data-label="Status">
                            @if ($message->is_read)
                                <span class="badge bg-gray-100 text-gray-600">Dibaca</span>
                            @else
                                <span class="badge bg-amber-100 text-amber-700">Baru</span>
                            @endif
                        </td>
                        <td data-label="Waktu" class="text-xs text-gray-500">{{ $message->created_at?->format('d/m/Y H:i') }}</td>
                        <td data-label="" class="text-right">
                            <div class="inline-flex items-center gap-1">
                                <button type="button" class="icon-btn icon-btn-brand" title="Baca"
                                    data-modal-url="{{ route('admin.messages.show', $message) }}">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </button>
                                @can('message.delete')
                                    <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                        data-delete-url="{{ route('admin.messages.destroy', $message) }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td data-label="" colspan="5" class="py-12 text-center text-sm text-gray-400">Tidak ada pesan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">{{ $messages->links() }}</div>
</div>
