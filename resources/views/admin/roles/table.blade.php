<div class="card overflow-hidden">
    <form data-table-search action="{{ route('admin.roles.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative w-full sm:w-auto">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari role…" class="input w-full pl-9 sm:w-64">
        </div>
        <button type="submit" class="btn-secondary w-full sm:w-auto">Cari</button>
        <span class="w-full text-right text-xs text-gray-400 sm:ml-auto sm:w-auto">{{ $roles->total() }} role</span>
    </form>

    <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel role">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Nama Role</th>
                    <th>Jumlah Permission</th>
                    <th>Jumlah Pengguna</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <td data-label="Nama Role" class="font-medium text-gray-800">{{ $role->name }}</td>
                        <td data-label="Jumlah Permission"><span class="badge bg-brand-50 text-brand-700">{{ $role->permissions_count }}</span></td>
                        <td data-label="Jumlah Pengguna">{{ $role->users_count }}</td>
                        <td data-label="" class="text-right">
                            <div class="inline-flex items-center gap-1">
                                @can('role.edit')
                                    <button type="button" class="icon-btn icon-btn-brand" title="Edit"
                                        data-modal-url="{{ route('admin.roles.edit', $role) }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </button>
                                @endcan
                                @can('role.delete')
                                    @if ($role->name !== 'Super Admin')
                                        <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                            data-delete-url="{{ route('admin.roles.destroy', $role) }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td data-label="" colspan="4" class="py-12 text-center text-sm text-gray-400">Tidak ada role.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">{{ $roles->links() }}</div>
</div>
