<div id="site-preloader" class="site-preloader" role="status" aria-live="polite"
     aria-label="Memuat {{ setting('site_name', config('app.name')) }}">
    <div class="text-center">
        <div class="site-preloader__logo">
            <img src="{{ setting_image('logo') }}" alt="" aria-hidden="true">
        </div>
        <p class="site-preloader__name">{{ setting('site_name', config('app.name')) }}</p>
        <p class="site-preloader__hint">Menyiapkan halaman</p>
    </div>
</div>

<noscript>
    <style>
        #site-preloader { display: none !important; }
    </style>
</noscript>
