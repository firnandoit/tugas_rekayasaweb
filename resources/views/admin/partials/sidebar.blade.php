<aside
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-brand-900 text-brand-100 transition-transform lg:translate-x-0"
    :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <a href="{{ route('admin.dashboard') }}" data-spa-link @click="sidebar = false" class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
        <img src="{{ setting_image('logo') }}" alt="Logo" class="h-10 w-10 rounded-full bg-white object-contain p-0.5">
        <span class="text-sm font-bold leading-tight text-white">{{ setting('site_name', config('app.name')) }}</span>
    </a>

    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
        @foreach (config('admin_menu') as $group)
            @php
                $items = collect($group['items'])->filter(fn ($item) => auth()->user()->can($item['permission']));
            @endphp
            @if ($items->isNotEmpty())
                <div>
                    @if ($group['label'])
                        <p class="mb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-brand-300">{{ $group['label'] }}</p>
                    @endif
                    <ul class="space-y-0.5">
                        @foreach ($items as $item)
                            @php
                                $base = str_replace('.index', '', $item['route']);
                                $active = request()->routeIs($item['route']) || request()->routeIs($base.'.*');
                                $activeClass = 'bg-brand-700 text-white';
                                $inactiveClass = 'text-brand-100 hover:bg-brand-800 hover:text-white';
                            @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   data-spa-link
                                   data-nav-path="{{ parse_url(route($item['route']), PHP_URL_PATH) }}"
                                   @if ($item['route'] === 'admin.dashboard') data-nav-exact @endif
                                   data-active-class="{{ $activeClass }}"
                                   data-inactive-class="{{ $inactiveClass }}"
                                   @click="sidebar = false"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? $activeClass : $inactiveClass }}">
                                    <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-brand-200 hover:bg-brand-800 hover:text-white">
            <x-icon name="external" class="h-4 w-4" /> Lihat Situs Publik
        </a>
    </div>
</aside>
