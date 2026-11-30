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
<body class="h-full bg-gray-100 font-sans text-gray-800 antialiased" x-data="{ sidebar: false }" data-admin-base="{{ parse_url(url('/admin'), PHP_URL_PATH) }}">
    <div id="spa-progress" class="pointer-events-none fixed inset-x-0 top-0 z-[80] h-0.5 opacity-0 transition-opacity duration-200">
        <div class="h-full w-0 bg-brand-500 transition-all duration-300 ease-out"></div>
    </div>

    <div x-show="sidebar" x-transition.opacity class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" @click="sidebar = false" style="display:none"></div>

    @include('admin.partials.sidebar')

    <div class="lg:pl-64">
        @include('admin.partials.topbar')

        <main id="admin-content" class="p-4 sm:p-6">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm font-medium text-green-700">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 pb-6 text-xs text-gray-400">
            &copy; {{ date('Y') }} {{ setting('site_name', config('app.name')) }}. Panel Administrasi.
        </footer>
    </div>

    <div id="modal-root"></div>
    <div id="toast-container" class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-80 flex-col gap-2"></div>

    @stack('scripts')
</body>
</html>
