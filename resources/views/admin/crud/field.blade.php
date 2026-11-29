@php
    use Illuminate\Support\Facades\Storage;

    $type = $field['type'] ?? 'text';
    $name = $field['name'];
    $value = old($name, data_get($record, $name));
    $full = $field['col'] ?? (in_array($type, ['textarea', 'richtext', 'image', 'file'], true) ? 'sm:col-span-2' : '');
@endphp

<div class="{{ $full }}">
    @if ($type === 'checkbox')
        <input type="hidden" name="{{ $name }}" value="0">
        <label class="flex items-center gap-2 pt-6">
            <input type="checkbox" name="{{ $name }}" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                @checked((bool) $value)>
            <span class="text-sm font-medium text-gray-700">{{ $field['label'] }}</span>
        </label>
        @if (! empty($field['hint']))
            <p class="mt-1 text-xs text-gray-400">{{ $field['hint'] }}</p>
        @endif
    @else
        <label for="field-{{ $name }}" class="label">
            {{ $field['label'] }}
            @if (! empty($field['required']))
                <span class="text-red-500">*</span>
            @endif
        </label>

        @switch($type)
            @case('textarea')
                <textarea id="field-{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" class="input" placeholder="{{ $field['placeholder'] ?? '' }}">{{ $value }}</textarea>
                @break

            @case('richtext')
                <textarea id="field-{{ $name }}" name="{{ $name }}" class="input richtext">{{ $value }}</textarea>
                @break

            @case('select')
                <select id="field-{{ $name }}" name="{{ $name }}" class="input">
                    @if (! empty($field['placeholder']))
                        <option value="">{{ $field['placeholder'] }}</option>
                    @endif
                    @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
                @break

            @case('image')
                <div data-image-field class="rounded-lg border border-dashed border-gray-300 p-3">
                    <div class="flex items-center gap-4">
                        <img data-image-preview src="{{ $value ? Storage::disk('public')->url($value) : asset('images/placeholder.svg') }}"
                             alt="Pratinjau" class="h-20 w-28 rounded-lg object-cover ring-1 ring-gray-200">
                        <div class="flex-1">
                            <input type="file" id="field-{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="input" data-image-input>
                            <p class="mt-1 text-xs text-gray-400">JPG, PNG, atau WEBP. Maks 2 MB, otomatis diperkecil ke lebar 1600px.</p>
                            @if ($value)
                                <label class="mt-2 inline-flex items-center gap-2 text-xs font-medium text-red-600">
                                    <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                    Hapus gambar saat disimpan
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
                @break

            @case('file')
                <div class="rounded-lg border border-dashed border-gray-300 p-3">
                    <input type="file" id="field-{{ $name }}" name="{{ $name }}" class="input">
                    <p class="mt-1 text-xs text-gray-400">{{ $field['hint'] ?? 'Maks 5 MB.' }}</p>
                    @if ($value)
                        <div class="mt-2 flex items-center gap-2 text-xs">
                            <a href="{{ Storage::disk('public')->url($value) }}" target="_blank" class="font-medium text-brand-700 underline">Lihat berkas saat ini</a>
                            <label class="inline-flex items-center gap-1 font-medium text-red-600">
                                <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                Hapus
                            </label>
                        </div>
                    @endif
                </div>
                @break

            @case('password')
                <input type="password" id="field-{{ $name }}" name="{{ $name }}" class="input" autocomplete="new-password" placeholder="{{ $record ? 'Kosongkan jika tidak diubah' : '' }}">
                @if (! empty($field['hint']))
                    <p class="mt-1 text-xs text-gray-400">{{ $field['hint'] }}</p>
                @endif
                @break

            @case('number')
                <input type="number" id="field-{{ $name }}" name="{{ $name }}" value="{{ $value }}" class="input"
                    min="{{ $field['min'] ?? 0 }}" step="{{ $field['step'] ?? 1 }}" placeholder="{{ $field['placeholder'] ?? '' }}">
                @break

            @case('date')
                <input type="date" id="field-{{ $name }}" name="{{ $name }}" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d') : '' }}" class="input">
                @break

            @case('datetime')
                <input type="datetime-local" id="field-{{ $name }}" name="{{ $name }}" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '' }}" class="input">
                @break

            @case('color')
                <div class="flex items-center gap-2">
                    <input type="color" id="field-{{ $name }}" name="{{ $name }}" value="{{ $value ?: '#047857' }}" class="h-10 w-14 cursor-pointer rounded border border-gray-300">
                    <span class="text-xs text-gray-400">{{ $value }}</span>
                </div>
                @break

            @default
                <input type="{{ $type }}" id="field-{{ $name }}" name="{{ $name }}" value="{{ $value }}" class="input"
                    placeholder="{{ $field['placeholder'] ?? '' }}"
                    @if (! empty($field['maxlength'])) maxlength="{{ $field['maxlength'] }}" @endif
                    @if (! empty($field['step'])) step="{{ $field['step'] }}" @endif>
        @endswitch

        @if (! empty($field['hint']) && $type !== 'password' && $type !== 'file')
            <p class="mt-1 text-xs text-gray-400">{{ $field['hint'] }}</p>
        @endif
    @endif
</div>
