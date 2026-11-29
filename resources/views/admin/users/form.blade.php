<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-xl px-4">
        <form data-crud-form
              action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}"
              method="POST" class="card">
            @csrf
            @if ($user)
                @method('PUT')
            @endif

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-bold text-gray-900">{{ $user ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <label class="label" for="name">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}" class="input" required>
                </div>

                <div>
                    <label class="label" for="email">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" class="input" required>
                </div>

                <div>
                    <label class="label" for="password">Kata Sandi {{ $user ? '' : '*' }}</label>
                    <input type="password" id="password" name="password" class="input" autocomplete="new-password"
                        placeholder="{{ $user ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
                </div>

                <div>
                    <label class="label">Role</label>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($roles as $role)
                            <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                                    @checked($user?->hasRole($role->name))>
                                <span>{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                            @checked(old('is_active', $user?->is_active ?? true))>
                        <span class="text-sm font-medium text-gray-700">Akun aktif (dapat login)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
