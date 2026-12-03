<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

if (! function_exists('settings_all')) {
    /**
     * All settings as a key => value array, cached until any setting changes.
     */
    function settings_all(): array
    {
        try {
            return Cache::rememberForever('settings.all', fn () => Setting::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            return [];
        }
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        $value = settings_all()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }
}

if (! function_exists('setting_image')) {
    /**
     * Public URL for an uploaded setting image, or the placeholder when empty.
     */
    function setting_image(string $key, ?string $fallback = null): string
    {
        $value = setting($key);

        if ($value) {
            return Storage::disk('public')->url($value);
        }

        return $fallback ?: asset('images/placeholder.svg');
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(?DateTimeInterface $date, bool $withTime = false): string
    {
        if (! $date) {
            return '-';
        }

        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $text = $date->format('j').' '.$bulan[(int) $date->format('n') - 1].' '.$date->format('Y');

        return $withTime ? $text.', '.$date->format('H:i') : $text;
    }
}

if (! function_exists('rupiah')) {
    function rupiah(float|int $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}

if (! function_exists('sanitize_html')) {
    /**
     * Membersihkan HTML dari editor sebelum ditampilkan. Konten berita, halaman,
     * pengumuman, dan agenda disimpan sebagai HTML mentah dan dirender dengan
     * {!! !!}, sehingga akun operator bisa menyisipkan <script> yang jalan di
     * browser pengunjung maupun admin lain tanpa ini.
     */
    function sanitize_html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        static $sanitizer = null;

        $sanitizer ??= new HtmlSanitizer(
            (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowAttribute('class', '*')
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowMediaSchemes(['http', 'https'])
        );

        return $sanitizer->sanitize($html);
    }
}
