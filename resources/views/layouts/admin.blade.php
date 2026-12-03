<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; Admin {{ setting('site_name', config('app.name')) }}</title>
    <link rel="icon" href="{{ setting_image('favicon') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
    @stack('head')
</head>
<body class="h-full bg-gray-50 font-sans text-gray-800 antialiased" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false" data-admin-base="{{ parse_url(url('/admin'), PHP_URL_PATH) }}">
    <div id="spa-progress" class="pointer-events-none fixed inset-x-0 top-0 z-[80] h-0.5 opacity-0 transition-opacity duration-200">
        <div class="h-full w-0 bg-brand-500 transition-all duration-300 ease-out"></div>
    </div>

    <div x-show="sidebar" x-transition.opacity class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" @click="sidebar = false" style="display:none"></div>

    @include('admin.partials.sidebar')

    <div class="lg:pl-64">
        @include('admin.partials.topbar')

        <main id="admin-content" class="mx-auto w-full max-w-[1440px] p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div class="mb-4 flex items-start gap-2 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800 ring-1 ring-green-100">
                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mx-auto w-full max-w-[1440px] px-4 pb-6 text-xs text-gray-400 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ setting('site_name', config('app.name')) }}. Panel Administrasi.
        </footer>
    </div>

    <div id="modal-root"></div>
    <div id="toast-container" class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2 sm:w-80"></div>

    @stack('scripts')
</body>
</html>
