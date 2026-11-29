@props(['title', 'subtitle' => null, 'align' => 'center'])

<div class="mb-8 {{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : '' }}">
    <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-brand-700">
        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
        {{ setting('site_name', config('app.name')) }}
    </span>
    <h2 class="mt-3 text-2xl font-extrabold text-gray-900 sm:text-3xl">{{ $title }}</h2>
    @if ($subtitle)
        <p class="mt-2 text-sm leading-relaxed text-gray-500 sm:text-base">{{ $subtitle }}</p>
    @endif
</div>
