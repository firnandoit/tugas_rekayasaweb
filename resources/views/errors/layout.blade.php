{{--
    Layout halaman error. Sengaja tidak memakai layouts.public dan tidak memanggil
    helper setting(): saat database mati (500) atau view gagal dikompilasi, halaman
    ini tetap harus bisa tampil. Semua CSS ditulis inline, tanpa Vite, tanpa font
    eksternal, tanpa query.
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: #f8fafc;
            color: #334155;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .card {
            width: 100%;
            max-width: 34rem;
            padding: 2.5rem 2rem;
            border-radius: 1rem;
            background: #fff;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .code {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #047857;
            background: #ecfdf5;
            border-radius: 999px;
            padding: 0.25rem 0.75rem;
        }

        h1 {
            margin: 1rem 0 0;
            font-size: 1.5rem;
            line-height: 1.3;
            font-weight: 800;
            color: #0f172a;
        }

        p {
            margin: 0.75rem 0 0;
            font-size: 0.9375rem;
            color: #475569;
        }

        .actions {
            margin-top: 1.75rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }

        .btn {
            display: inline-block;
            padding: 0.625rem 1.125rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        button.btn {
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            border: 0;
            cursor: pointer;
        }

        .btn-primary {
            background: #047857;
            color: #fff;
        }

        .btn-primary:hover {
            background: #065f46;
        }

        .btn-secondary {
            background: #fff;
            color: #334155;
            box-shadow: inset 0 0 0 1px #cbd5e1;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
        }

        .btn:focus-visible {
            outline: 2px solid #047857;
            outline-offset: 2px;
        }

        .footnote {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        @media (min-width: 640px) {
            .card {
                padding: 3rem;
            }

            h1 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>

<body>
    <main class="card">
        <span class="code">Error @yield('code')</span>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @yield('actions')
        </div>

        @hasSection('footnote')
            <p class="footnote">@yield('footnote')</p>
        @endif
    </main>
</body>

</html>
