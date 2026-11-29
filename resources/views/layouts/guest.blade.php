<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Masuk' }} &middot; {{ setting('site_name', config('app.name')) }}</title>
        <link rel="icon" href="{{ setting_image('favicon') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen">
            <div class="relative hidden w-1/2 flex-col justify-between bg-brand-800 p-12 text-white lg:flex">
                <div class="absolute inset-0 opacity-20" style="background-image:url('{{ setting_image('background_page_header') }}');background-size:cover;background-position:center"></div>
                <a href="{{ url('/') }}" class="relative flex items-center gap-3">
                    <img src="{{ setting_image('logo') }}" alt="Logo" class="h-14 w-14 rounded-full bg-white object-contain p-1">
                    <span class="text-lg font-bold leading-tight">{{ setting('site_name', config('app.name')) }}</span>
                </a>
                <div class="relative">
                    <p class="font-arabic text-3xl leading-loose text-accent-300">اَلْعِلْمُ نُوْرٌ</p>
                    <h1 class="mt-4 text-3xl font-bold">Portal Informasi Madrasah</h1>
                    <p class="mt-3 max-w-md text-brand-100">{{ setting('tagline', 'Membangun generasi Qurani, berilmu, dan berakhlak mulia.') }}</p>
                </div>
                <p class="relative text-sm text-brand-200">&copy; {{ date('Y') }} {{ setting('site_name', config('app.name')) }}</p>
            </div>

            <div class="flex w-full flex-col justify-center px-6 py-12 lg:w-1/2">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ url('/') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <img src="{{ setting_image('logo') }}" alt="Logo" class="h-12 w-12 rounded-full object-contain">
                        <span class="font-bold">{{ setting('site_name', config('app.name')) }}</span>
                    </a>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
