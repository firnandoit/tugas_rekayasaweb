<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-gray-200 bg-white px-4 sm:px-6">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" class="inline-flex items-center gap-2 rounded-lg px-2.5 py-2 text-gray-600 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 lg:hidden" @click="sidebar = !sidebar" aria-label="Buka menu navigasi">
            <x-icon name="menu" class="h-5 w-5" />
            <span class="text-sm font-semibold">Menu</span>
        </button>
        <div class="min-w-0">
            <h1 id="page-title" class="truncate text-base font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
            <p id="page-subtitle" class="truncate text-xs text-gray-500">@yield('subtitle', 'Panel Administrasi Madrasah')</p>
        </div>
    </div>

    <div class="flex items-center gap-2" x-data="{ open: false }" @keydown.escape.window="open = false">
        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-500">{{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}</p>
        </div>
        <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true" aria-label="Menu pengguna"
            class="flex items-center gap-2 rounded-full p-1 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <x-icon name="chevron-down" class="h-4 w-4 text-gray-400" />
        </button>

        <div x-show="open" x-transition @click.outside="open = false" class="absolute right-4 top-14 z-30 w-52 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-lg" style="display:none">
            <div class="border-b border-gray-100 px-4 py-2 sm:hidden">
                <p class="truncate text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-gray-500">{{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 transition hover:bg-gray-50">
                <x-icon name="user" class="h-4 w-4" /> Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-red-600 transition hover:bg-red-50">
                    <x-icon name="logout" class="h-4 w-4" /> Keluar
                </button>
            </form>
        </div>
    </div>
</header>
