@props(['title', 'subtitle' => null])

<section class="relative overflow-hidden bg-brand-900">
    <img src="{{ setting_image('background_page_header') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-20">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-950/80 to-brand-800/60"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <nav class="mb-3 flex items-center gap-2 text-xs font-medium text-brand-200">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <span class="text-white">{{ $title }}</span>
        </nav>
        <h1 class="text-2xl font-extrabold text-white sm:text-3xl lg:text-4xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-sm text-brand-100 sm:text-base">{{ $subtitle }}</p>
        @endif
    </div>
</section>
