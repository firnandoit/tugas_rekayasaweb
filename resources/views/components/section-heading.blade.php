@props(['title', 'subtitle' => null, 'align' => 'center'])

<div class="mb-8 {{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">{{ $title }}</h2>
    @if ($subtitle)
        <p class="mt-2 text-sm leading-relaxed text-gray-600 sm:text-base">{{ $subtitle }}</p>
    @endif
</div>
