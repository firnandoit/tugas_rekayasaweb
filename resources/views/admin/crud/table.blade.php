@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    // Semakin banyak kolom, semakin cepat tabel berubah menjadi kartu di layar sempit.
    $cellCount = count($config['columns']) + 1;
    $tableModifier = $cellCount >= 7 ? 'table-admin--xwide' : ($cellCount >= 6 ? 'table-admin--wide' : '');
@endphp

<div class="card overflow-hidden">
    <form data-table-search action="{{ route($config['route'].'.index') }}" method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
        <div class="relative w-full sm:w-auto">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($config['title']) }}…" class="input w-full pl-9 sm:w-64">
        </div>
        <button type="submit" class="btn-secondary w-full sm:w-auto">Cari</button>
        @if (request('q'))
            <a href="{{ route($config['route'].'.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Reset</a>
        @endif
        <span class="w-full text-right text-xs text-gray-400 sm:ml-auto sm:w-auto">{{ $items->total() }} data</span>
    </form>

    <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel {{ $config['title'] }}">
        <table class="table-admin {{ $tableModifier }}">
            <thead>
                <tr>
                    @foreach ($config['columns'] as $column)
                        <th>{{ $column['label'] }}</th>
                    @endforeach
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @foreach ($config['columns'] as $column)
                            @php $value = data_get($item, $column['key']); @endphp
                            <td data-label="{{ $column['label'] }}">
                                @switch($column['type'] ?? 'text')
                                    @case('image')
                                        <img src="{{ $value ? Storage::disk('public')->url($value) : asset('images/placeholder.svg') }}" alt="" class="h-10 w-14 rounded-md object-cover ring-1 ring-gray-200">
                                        @break

                                    @case('badge')
                                        <span class="badge {{ $column['colors'][$value] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $column['map'][$value] ?? $value }}
                                        </span>
                                        @break

                                    @case('bool')
                                        @if ($value)
                                            <span class="badge bg-green-100 text-green-700">Aktif</span>
                                        @else
                                            <span class="badge bg-gray-100 text-gray-600">Nonaktif</span>
                                        @endif
                                        @break

                                    @case('date')
                                        {{ $value ? tanggal_id($value) : '-' }}
                                        @break

                                    @case('datetime')
                                        {{ $value ? tanggal_id($value, true) : '-' }}
                                        @break

                                    @default
                                        {{ Str::limit(strip_tags((string) $value), 70) ?: '-' }}
                                @endswitch
                            </td>
                        @endforeach

                        <td data-label="" class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                @if (isset($config['view']) && $config['view'])
                                    <a href="{{ $config['view']($item) }}" target="_blank" rel="noopener" class="icon-btn icon-btn-brand" title="Lihat">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                @endif

                                @if (isset($config['extra_action']))
                                    <button type="button" class="icon-btn icon-btn-brand" title="{{ $config['extra_action']['label'] }}"
                                        data-modal-url="{{ $config['extra_action']['url']($item) }}">
                                        <x-icon :name="$config['extra_action']['icon'] ?? 'gallery'" class="h-4 w-4" />
                                    </button>
                                @endif

                                @if (auth()->user()->can($config['permission'].'.edit'))
                                    <button type="button" class="icon-btn icon-btn-brand" title="Edit"
                                        data-modal-url="{{ route($config['route'].'.edit', $item->getKey()) }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </button>
                                @endif

                                @if (auth()->user()->can($config['permission'].'.delete'))
                                    <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                        data-delete-url="{{ route($config['route'].'.destroy', $item->getKey()) }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td data-label="" colspan="{{ count($config['columns']) + 1 }}" class="py-12 text-center text-sm text-gray-400">
                            Belum ada data{{ request('q') ? ' yang cocok dengan pencarian' : '' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-4">
        {{ $items->links() }}
    </div>
</div>
