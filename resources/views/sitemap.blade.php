<?php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    @foreach (['berita.index', 'guru.index', 'program.index', 'ekstrakurikuler.index', 'fasilitas.index', 'prestasi.index', 'galeri.index', 'unduhan.index', 'pengumuman.index', 'agenda.index', 'ppdb.index', 'kontak.index'] as $routeName)
        <url>
            <loc>{{ route($routeName) }}</loc>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach

    @foreach ($pages as $page)
        <url>
            <loc>{{ route('profil.show', $page->slug) }}</loc>
            <lastmod>{{ $page->updated_at?->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach

    @foreach ($posts as $post)
        <url>
            <loc>{{ route('berita.show', $post->slug) }}</loc>
            <lastmod>{{ $post->updated_at?->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach

    @foreach ($galleries as $gallery)
        <url>
            <loc>{{ route('galeri.show', $gallery->slug) }}</loc>
            <lastmod>{{ $gallery->updated_at?->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.5</priority>
        </url>
    @endforeach
</urlset>
