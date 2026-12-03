<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-3xl px-4">
        <form data-crud-form
              action="{{ $role ? route('admin.roles.update', $role) : route('admin.roles.store') }}"
              method="POST" class="card">
            @csrf
            @if ($role)
                @method('PUT')
            @endif

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-bold text-gray-900">{{ $role ? 'Edit Role' : 'Tambah Role' }}</h2>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <label class="label" for="name">Nama Role <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $role?->name) }}" class="input"
                        @readonly($role?->name === 'Super Admin') required>
                </div>

                <div>
                    <p class="label">Hak Akses per Modul</p>
                    <p class="mb-2 text-xs text-gray-500 sm:hidden">Geser tabel ke samping untuk melihat semua hak akses.</p>
                    <div class="overflow-x-auto rounded-lg border border-gray-200" tabindex="0" aria-label="Matriks hak akses per modul">
                        <table class="w-full min-w-[560px] text-sm">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="sticky left-0 z-10 border-r border-gray-100 bg-gray-50 px-4 py-2 text-left">Modul</th>
                                    @foreach ($actions as $action)
                                        <th class="px-3 py-2 text-center">{{ ucfirst($action) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modules as $module => $label)
                                    <tr class="border-t border-gray-100">
                                        <td class="sticky left-0 z-10 border-r border-gray-100 bg-white px-4 py-2 font-medium text-gray-700">{{ $label }}</td>
                                        @foreach ($actions as $action)
                                            @php $permission = $module.'.'.$action; @endphp
                                            <td class="px-3 py-2 text-center">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                                    class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                                                    @checked(in_array($permission, old('permissions', $assigned), true))>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <p class="label">Hak Akses Tambahan</p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                        @foreach ($extras as $permission => $label)
                            <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm">
                                <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                    class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                                    @checked(in_array($permission, old('permissions', $assigned), true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
