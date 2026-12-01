<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('meta_title', setting('site_name', config('app.name')) . ' | ' . setting('tagline', ''))</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('meta_title', setting('site_name', config('app.name')))">
    <meta property="og:description" content="@yield('meta_description', setting('meta_description'))">
    <meta property="og:image" content="@yield('og_image', setting_image('hero_image'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ setting_image('favicon') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="bg-white font-sans text-gray-700 antialiased" x-data="{ mobileMenu: false }" @keydown.escape.window="mobileMenu = false">
    @if (request()->routeIs('home'))
        @include('partials.preloader')
    @endif
    @php
    $navMenus = \App\Models\Menu::active()
    ->whereNull('parent_id')
    ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('order')])
    ->orderBy('order')
    ->get();

    // Maksimal 6 menu utama tampil langsung agar tidak menimpa logo, sisanya masuk dropdown "Lainnya"
    $primaryMenus = $navMenus->take(6);
    $moreMenus = $navMenus->skip(6);

    $isMoreActive = $moreMenus->contains(function ($m) {
    if ($m->url !== '#' && url($m->url) === url()->current()) {
    return true;
    }
    return $m->children->contains(fn ($c) => $c->url !== '#' && url($c->url) === url()->current());
    });
    @endphp

    {{-- Top Bar Info --}}
    <div class="hidden border-b border-brand-800/60 bg-brand-900 py-2 text-xs text-brand-100/90 md:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center divide-x divide-brand-700/80">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('telepon', '')) }}"
                    class="flex items-center gap-1.5 pr-4 transition hover:text-white">
                    <x-brand-icon name="phone" class="h-3.5 w-3.5 text-brand-300" />
                    <span>{{ setting('telepon', '-') }}</span>
                </a>
                <a href="mailto:{{ setting('email', '') }}"
                    class="flex items-center gap-1.5 pl-4 transition hover:text-white">
                    <x-brand-icon name="mail" class="h-3.5 w-3.5 text-brand-300" />
                    <span>{{ setting('email', '-') }}</span>
                </a>
            </div>

            <div class="flex items-center gap-1.5">
                @foreach (['facebook', 'instagram', 'youtube', 'tiktok'] as $social)
                @php $socialUrl = setting('sosmed.' . $social) ?: setting($social); @endphp
                @if ($socialUrl)
                <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer"
                    class="flex h-6 w-6 items-center justify-center rounded-md text-brand-200 transition hover:bg-brand-800 hover:text-white"
                    aria-label="{{ ucfirst($social) }}">
                    <x-brand-icon :name="$social" class="h-3.5 w-3.5" />
                </a>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- Main Header --}}
    <header class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/95 shadow-sm backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[4.5rem] sm:px-6 lg:px-8">

            {{-- Brand Logo & Name (shrink-0 agar tidak pernah tertimpa menu) --}}
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-brand-50/70 p-1 ring-1 ring-brand-100 transition group-hover:ring-brand-300 sm:h-11 sm:w-11">
                    <img src="{{ setting_image('logo') }}" alt="Logo {{ setting('site_name') }}" class="h-full w-full object-contain">
                </div>
                <div class="max-w-[170px] leading-tight sm:max-w-[240px]">
                    <span class="block truncate text-sm font-extrabold tracking-tight text-brand-900 transition group-hover:text-brand-700 sm:text-base">
                        {{ setting('site_name', config('app.name')) }}
                    </span>
                    @if (setting('tagline'))
                    <span class="hidden truncate text-[11px] font-medium text-gray-500 sm:block">
                        {{ setting('tagline') }}
                    </span>
                    @endif
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden items-center gap-1 xl:flex" aria-label="Navigasi Utama">
                @foreach ($primaryMenus as $menu)
                @php
                $hasChildren = $menu->children->isNotEmpty();
                $isCurrent = $menu->url !== '#' && url($menu->url) === url()->current();
                $isChildCurrent = $hasChildren && $menu->children->contains(fn ($c) => $c->url !== '#' && url($c->url) === url()->current());
                $isActive = $isCurrent || $isChildCurrent;
                @endphp

                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape.window="open = false">
                    @if ($menu->url === '#')
                    <button type="button" @click="open = !open"
                        class="flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition {{ $isActive ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50 hover:text-brand-700' }}">
                        <span>{{ $menu->title }}</span>
                        @if ($hasChildren)
                        <x-brand-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
                        @endif
                    </button>
                    @else
                    <a href="{{ url($menu->url) }}"
                        class="flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition {{ $isActive ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50 hover:text-brand-700' }}">
                        <span>{{ $menu->title }}</span>
                        @if ($hasChildren)
                        <x-brand-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
                        @endif
                    </a>
                    @endif

                    {{-- Dropdown Menu --}}
                    @if ($hasChildren)
                    <div x-show="open" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute left-0 top-full z-50 w-56 pt-2">
                        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white p-1.5 shadow-xl ring-1 ring-black/5">
                            @foreach ($menu->children as $child)
                            @php $childActive = $child->url !== '#' && url($child->url) === url()->current(); @endphp
                            <a href="{{ $child->url === '#' ? '#' : url($child->url) }}"
                                class="block rounded-lg px-3.5 py-2 text-sm font-medium transition {{ $childActive ? 'bg-brand-50 font-semibold text-brand-700' : 'text-gray-600 hover:bg-brand-50/70 hover:text-brand-700' }}">
                                {{ $child->title }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach

                {{-- Dropdown Otomatis "Lainnya" untuk Menu ke-7 dst --}}
                @if ($moreMenus->isNotEmpty())
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open"
                        class="flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition {{ $isMoreActive ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50 hover:text-brand-700' }}">
                        <span>Lainnya</span>
                        <x-brand-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
                    </button>

                    <div x-show="open" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute right-0 top-full z-50 pt-2 {{ $moreMenus->count() > 4 ? 'w-96' : 'w-56' }}">
                        <div class="rounded-xl border border-gray-100 bg-white p-2 shadow-xl ring-1 ring-black/5">
                            <div class="{{ $moreMenus->count() > 4 ? 'grid grid-cols-2 gap-1' : 'space-y-0.5' }}">
                                @foreach ($moreMenus as $more)
                                @php $moreActive = $more->url !== '#' && url($more->url) === url()->current(); @endphp
                                <a href="{{ $more->url === '#' ? '#' : url($more->url) }}"
                                    class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ $moreActive ? 'bg-brand-50 font-semibold text-brand-700' : 'text-gray-600 hover:bg-brand-50/70 hover:text-brand-700' }}">
                                    {{ $more->title }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </nav>

            {{-- Right Actions (CTA + Mobile Toggle) --}}
            <div class="flex shrink-0 items-center gap-2.5">
                <a href="{{ route('ppdb.index') }}"
                    class="hidden items-center gap-1.5 whitespace-nowrap rounded-xl bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-700/20 transition hover:bg-brand-800 hover:shadow-md active:scale-[0.98] sm:inline-flex">
                    <span>Daftar PPDB</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <button type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-600 transition hover:bg-gray-50 hover:text-brand-700 xl:hidden"
                    @click="mobileMenu = !mobileMenu"
                    :aria-expanded="mobileMenu"
                    aria-label="Toggle menu navigasi">
                    <svg x-show="!mobileMenu" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div x-show="mobileMenu" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-gray-100 bg-white shadow-lg xl:hidden">
            <div class="space-y-1 px-4 py-4">
                @foreach ($navMenus as $menu)
                @php
                $hasChildren = $menu->children->isNotEmpty();
                $isCurrent = $menu->url !== '#' && url($menu->url) === url()->current();
                $isChildCurrent = $hasChildren && $menu->children->contains(fn ($c) => $c->url !== '#' && url($c->url) === url()->current());
                @endphp

                @if ($hasChildren)
                <div x-data="{ subOpen: {{ $isChildCurrent ? 'true' : 'false' }} }" class="rounded-xl">
                    <div class="flex items-center justify-between">
                        @if ($menu->url === '#')
                        <button type="button" @click="subOpen = !subOpen"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm font-semibold {{ $isChildCurrent ? 'bg-brand-50 text-brand-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <span>{{ $menu->title }}</span>
                            <x-brand-icon name="chevron-down" class="h-4 w-4 text-gray-400 transition-transform duration-200" ::class="{ 'rotate-180 text-brand-600': subOpen }" />
                        </button>
                        @else
                        <a href="{{ url($menu->url) }}"
                            class="flex-1 rounded-xl px-3 py-2.5 text-sm font-semibold {{ $isCurrent ? 'bg-brand-50 text-brand-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            {{ $menu->title }}
                        </a>
                        <button type="button" @click="subOpen = !subOpen" class="rounded-lg p-2.5 text-gray-500 hover:bg-gray-100" aria-label="Buka submenu {{ $menu->title }}">
                            <x-brand-icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" ::class="{ 'rotate-180 text-brand-600': subOpen }" />
                        </button>
                        @endif
                    </div>

                    <div x-show="subOpen" class="ml-3 mt-1 space-y-1 border-l-2 border-brand-100 pl-3">
                        @foreach ($menu->children as $child)
                        @php $childActive = $child->url !== '#' && url($child->url) === url()->current(); @endphp
                        <a href="{{ $child->url === '#' ? '#' : url($child->url) }}"
                            class="block rounded-lg px-3 py-2 text-sm {{ $childActive ? 'bg-brand-50 font-semibold text-brand-700' : 'text-gray-600 hover:bg-brand-50/70 hover:text-brand-700' }}">
                            {{ $child->title }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @else
                <a href="{{ $menu->url === '#' ? '#' : url($menu->url) }}"
                    class="block rounded-xl px-3 py-2.5 text-sm font-semibold {{ $isCurrent ? 'bg-brand-50 text-brand-700' : 'text-gray-700 hover:bg-gray-50 hover:text-brand-700' }}">
                    {{ $menu->title }}
                </a>
                @endif
                @endforeach

                <div class="pt-3">
                    <a href="{{ route('ppdb.index') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">
                        <span>Daftar PPDB Sekarang</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                {{-- Info Kontak di Mobile --}}
                <div class="mt-4 border-t border-gray-100 pt-4 text-xs text-gray-500">
                    <div class="flex flex-col gap-2">
                        @if (setting('telepon'))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('telepon')) }}" class="flex items-center gap-2 hover:text-brand-700">
                            <x-brand-icon name="phone" class="h-4 w-4 text-brand-600" />
                            <span>{{ setting('telepon') }}</span>
                        </a>
                        @endif
                        @if (setting('email'))
                        <a href="mailto:{{ setting('email') }}" class="flex items-center gap-2 hover:text-brand-700">
                            <x-brand-icon name="mail" class="h-4 w-4 text-brand-600" />
                            <span>{{ setting('email') }}</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '')) }}" target="_blank" rel="noopener noreferrer"
        class="fixed bottom-5 right-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-green-500 text-white shadow-lg transition hover:scale-105 hover:bg-green-600"
        aria-label="Hubungi via WhatsApp">
        <x-brand-icon name="whatsapp" class="h-7 w-7" />
    </a>
</body>

</html>