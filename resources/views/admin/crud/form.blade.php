<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-3xl px-4">
        <form data-crud-form
              action="{{ $record ? route($config['route'].'.update', $record->getKey()) : route($config['route'].'.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="card">
            @csrf
            @if ($record)
                @method('PUT')
            @endif

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-bold text-gray-900">{{ $record ? 'Edit' : 'Tambah' }} {{ $config['title'] }}</h2>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                @foreach ($config['fields'] as $field)
                    @include('admin.crud.field', ['field' => $field])
                @endforeach
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
