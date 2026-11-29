<div class="card overflow-hidden">
    <form data-table-search action="{{ route('admin.roles.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari role…" class="input w-64 pl-9">
        </div>
        <button type="submit" class="btn-secondary">Cari</button>
        <span class="ml-auto text-xs text-gray-400">{{ $roles->total() }} role</span>
    </form>

    <div class="overflow-x-auto">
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
                        <td class="font-medium text-gray-800">{{ $role->name }}</td>
                        <td><span class="badge bg-brand-50 text-brand-700">{{ $role->permissions_count }}</span></td>
                        <td>{{ $role->users_count }}</td>
                        <td class="text-right">
                            <div class="inline-flex items-center gap-1">
                                @can('role.edit')
                                    <button type="button" class="rounded-md p-2 text-gray-400 hover:bg-brand-50 hover:text-brand-700" title="Edit"
                                        data-modal-url="{{ route('admin.roles.edit', $role) }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </button>
                                @endcan
                                @can('role.delete')
                                    @if ($role->name !== 'Super Admin')
                                        <button type="button" class="rounded-md p-2 text-gray-400 hover:bg-red-50 hover:text-red-600" title="Hapus"
                                            data-delete-url="{{ route('admin.roles.destroy', $role) }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-12 text-center text-sm text-gray-400">Tidak ada role.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">{{ $roles->links() }}</div>
</div>
