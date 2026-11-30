<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-3">
        <button type="button" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 lg:hidden" @click="sidebar = !sidebar" aria-label="Buka menu">
            <x-icon name="menu" class="h-6 w-6" />
        </button>
        <div>
            <h1 id="page-title" class="text-base font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
            <p id="page-subtitle" class="text-xs text-gray-400">@yield('subtitle', 'Panel Administrasi Madrasah')</p>
        </div>
    </div>

    <div class="flex items-center gap-2" x-data="{ open: false }">
        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-400">{{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}</p>
        </div>
        <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full p-1 hover:bg-gray-100">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <x-icon name="chevron-down" class="h-4 w-4 text-gray-400" />
        </button>

        <div x-show="open" x-transition @click.outside="open = false" class="absolute right-4 top-14 w-48 overflow-hidden rounded-lg border border-gray-200 bg-white py-1 shadow-lg" style="display:none">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                <x-icon name="user" class="h-4 w-4" /> Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                    <x-icon name="logout" class="h-4 w-4" /> Keluar
                </button>
            </form>
        </div>
    </div>
</header>
