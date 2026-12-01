@php
    $footerMenus = \App\Models\Menu::active()->whereNull('parent_id')->orderBy('order')->take(6)->get();
@endphp

<footer class="mt-16 bg-brand-950 text-brand-100">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ setting_image('logo') }}" alt="Logo" class="h-12 w-12 rounded-full bg-white object-contain p-1">
                <span class="text-lg font-bold text-white">{{ setting('site_name', config('app.name')) }}</span>
            </a>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-brand-200">{{ setting('footer_text') }}</p>
            <div class="mt-5 flex items-center gap-3">
                @foreach (['facebook', 'instagram', 'youtube', 'tiktok'] as $social)
                    @if (setting($social))
                        <a href="{{ setting($social) }}" target="_blank" rel="noopener" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20" aria-label="{{ ucfirst($social) }}">
                            <x-brand-icon :name="$social" class="h-4 w-4" />
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Menu Cepat</h3>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($footerMenus as $menu)
                    <li>
                        @if ($menu->url === '#')
                            <span class="font-semibold text-brand-100">{{ $menu->title }}</span>
                        @else
                            <a href="{{ url($menu->url) }}" class="text-brand-200 transition hover:text-white">{{ $menu->title }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Hubungi Kami</h3>
            <ul class="mt-4 space-y-3 text-sm text-brand-200">
                <li class="flex gap-2.5">
                    <x-brand-icon name="map" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" />
                    <span>{{ setting('alamat') }}</span>
                </li>
                <li class="flex gap-2.5">
                    <x-brand-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" />
                    <span>{{ setting('telepon') }}</span>
                </li>
                <li class="flex gap-2.5">
                    <x-brand-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" />
                    <span>{{ setting('email') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-brand-300 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ setting('site_name', config('app.name')) }}. Hak cipta dilindungi.</p>
            <p>NPSN {{ setting('npsn', '-') }} &middot; Terakreditasi {{ setting('akreditasi', '-') }}</p>
        </div>
    </div>
</footer>
