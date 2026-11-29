<div class="card overflow-hidden">
    <form data-table-search action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email…" class="input w-64 pl-9">
        </div>
        <button type="submit" class="btn-secondary">Cari</button>
        <span class="ml-auto text-xs text-gray-400">{{ $users->total() }} pengguna</span>
    </form>

    <div class="overflow-x-auto">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="font-medium text-gray-800">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @forelse ($user->roles as $role)
                                    <span class="badge bg-brand-50 text-brand-700">{{ $role->name }}</span>
                                @empty
                                    <span class="text-xs text-gray-400">Tanpa role</span>
                                @endforelse
                            </div>
                        </td>
                        <td>
                            @if ($user->is_active)
                                <span class="badge bg-green-100 text-green-700">Aktif</span>
                            @else
                                <span class="badge bg-red-100 text-red-700">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="inline-flex items-center gap-1">
                                @can('user.edit')
                                    <button type="button" class="rounded-md p-2 text-gray-400 hover:bg-brand-50 hover:text-brand-700" title="Edit"
                                        data-modal-url="{{ route('admin.users.edit', $user) }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </button>
                                @endcan
                                @can('user.delete')
                                    @if ($user->id !== auth()->id())
                                        <button type="button" class="rounded-md p-2 text-gray-400 hover:bg-red-50 hover:text-red-600" title="Hapus"
                                            data-delete-url="{{ route('admin.users.destroy', $user) }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-12 text-center text-sm text-gray-400">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">{{ $users->links() }}</div>
</div>
