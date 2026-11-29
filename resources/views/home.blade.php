@extends('layouts.public')

@section('meta_title', setting('site_name', config('app.name')) . ' — ' . setting('tagline', ''))
@section('meta_description', setting('meta_description'))

@section('content')
    {{-- Hero --}}
    @if ($sliders->isNotEmpty())
        <section class="relative" x-data="{ active: 0, total: {{ $sliders->count() }} }" x-init="setInterval(() => active = (active + 1) % total, 6500)">
            @foreach ($sliders as $index => $slider)
                <div x-show="active === {{ $index }}" x-transition.opacity.duration.700ms class="relative">
                    <img src="{{ $slider->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($slider->image) : setting_image('hero_image') }}" alt="{{ $slider->title }}" class="h-[420px] w-full object-cover sm:h-[520px]">
                    <div class="absolute inset-0 bg-gradient-to-r from-brand-950/90 via-brand-900/70 to-brand-800/30"></div>
                    <div class="absolute inset-0">
                        <div class="mx-auto flex h-full max-w-7xl flex-col justify-center px-4 sm:px-6 lg:px-8">
                            <p class="font-arabic text-2xl text-accent-300">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                            <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ $slider->title }}</h1>
                            @if ($slider->subtitle)
                                <p class="mt-4 max-w-xl text-sm leading-relaxed text-brand-100 sm:text-base">{{ $slider->subtitle }}</p>
                            @endif
                            @if ($slider->link)
                                <div class="mt-7 flex flex-wrap gap-3">
                                    <a href="{{ url($slider->link) }}" class="btn-primary">Selengkapnya <x-brand-icon name="arrow-right" class="h-4 w-4" /></a>
                                    <a href="{{ route('kontak.index') }}" class="btn bg-white/10 text-white ring-1 ring-white/40 hover:bg-white/20">Hubungi Kami</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute bottom-5 left-1/2 flex -translate-x-1/2 gap-2">
                @foreach ($sliders as $index => $slider)
                    <button type="button" @click="active = {{ $index }}" :class="active === {{ $index }} ? 'w-8 bg-white' : 'w-2.5 bg-white/50'" class="h-2.5 rounded-full transition-all" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </section>
    @else
        <section class="relative overflow-hidden bg-brand-900">
            <img src="{{ setting_image('hero_image') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-900/80 to-brand-800/40"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <p class="font-arabic text-2xl text-accent-300">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ setting('hero_title') }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-brand-100 sm:text-base">{{ setting('hero_subtitle') }}</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ url(setting('hero_button_url', '/ppdb')) }}" class="btn-primary">{{ setting('hero_button_text', 'Daftar PPDB') }} <x-brand-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="{{ route('profil.show', 'sejarah') }}" class="btn bg-white/10 text-white ring-1 ring-white/40 hover:bg-white/20">Tentang Madrasah</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Statistik --}}
    <section class="relative z-10 mx-auto -mt-8 max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-3 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-gray-100 sm:grid-cols-4 sm:gap-4 sm:p-6">
            @foreach ([
                ['stat_siswa', 'Siswa Aktif'],
                ['stat_guru', 'Guru & Staf'],
                ['stat_prestasi', 'Prestasi'],
                ['stat_alumni', 'Alumni'],
            ] as [$key, $label])
                <div class="text-center">
                    <p class="text-2xl font-extrabold text-brand-700 sm:text-3xl">{{ setting($key, '0') }}<span class="text-accent-500">+</span></p>
                    <p class="mt-1 text-xs font-medium text-gray-500 sm:text-sm">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Sambutan --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div class="relative">
                <div class="absolute -left-4 -top-4 h-32 w-32 rounded-2xl bg-brand-100"></div>
                <img src="{{ setting_image('sambutan_photo') }}" alt="{{ setting('sambutan_name') }}" class="relative h-[360px] w-full rounded-2xl object-cover shadow-lg sm:h-[420px]">
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">{{ setting('sambutan_title') }}</span>
                <h2 class="mt-2 text-2xl font-extrabold text-gray-900 sm:text-3xl">Membangun Generasi Qur'ani dan Berprestasi</h2>
                <div class="prose-content mt-4 text-sm sm:text-base">{!! nl2br(e(setting('sambutan_text'))) !!}</div>
                <div class="mt-6 border-l-4 border-brand-500 pl-4">
                    <p class="font-bold text-gray-900">{{ setting('sambutan_name') }}</p>
                    <p class="text-sm text-gray-500">{{ setting('sambutan_position') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="bg-brand-50/60 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading :title="setting('keunggulan_title')" :subtitle="setting('keunggulan_subtitle')" />

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (range(1, 4) as $i)
                    @if (setting('keunggulan_'.$i.'_title'))
                        <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                            <img src="{{ setting_image('keunggulan_'.$i.'_image') }}" alt="{{ setting('keunggulan_'.$i.'_title') }}" class="h-36 w-full rounded-xl object-cover">
                            <h3 class="mt-4 font-bold text-gray-900">{{ setting('keunggulan_'.$i.'_title') }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ setting('keunggulan_'.$i.'_desc') }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <x-section-heading :title="setting('berita_title', 'Berita Terbaru')" align="left" />
            <a href="{{ route('berita.index') }}" class="mb-8 text-sm font-semibold text-brand-700 hover:underline">Semua berita &rarr;</a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @forelse ($posts as $post)
                <article class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                    <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                        <img src="{{ $post->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) : asset('images/placeholder.svg') }}"
                             alt="{{ $post->title }}" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    <div class="p-5">
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span class="badge bg-brand-50 text-brand-700">{{ $post->category?->name ?? 'Umum' }}</span>
                            <span>{{ tanggal_id($post->published_at) }}</span>
                        </div>
                        <h3 class="mt-3 line-clamp-2 font-bold leading-snug text-gray-900">
                            <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-brand-700">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ $post->excerpt }}</p>
                        <a href="{{ route('berita.show', $post->slug) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                            Baca selengkapnya <x-brand-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-3 rounded-xl bg-gray-50 p-8 text-center text-sm text-gray-400">Belum ada berita.</p>
            @endforelse
        </div>
    </section>

    {{-- Pengumuman & Agenda --}}
    <section class="bg-gray-50 py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xl font-extrabold text-gray-900">Pengumuman</h2>
                    <a href="{{ route('pengumuman.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('pengumuman.show', $announcement) }}" class="flex gap-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100 transition hover:ring-brand-200">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-brand-icon name="clock" class="h-5 w-5" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-gray-500">{{ strip_tags($announcement->content) }}</p>
                                <p class="mt-1 text-xs text-gray-400">{{ $announcement->start_date ? tanggal_id($announcement->start_date) : '' }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-xl bg-white p-6 text-sm text-gray-400 ring-1 ring-gray-100">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xl font-extrabold text-gray-900">Agenda Mendatang</h2>
                    <a href="{{ route('agenda.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($events as $event)
                        <a href="{{ route('agenda.show', $event) }}" class="flex gap-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100 transition hover:ring-brand-200">
                            <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-brand-700 text-white">
                                <span class="text-lg font-extrabold leading-none">{{ $event->start_at->format('d') }}</span>
                                <span class="text-[10px] uppercase">{{ $event->start_at->translatedFormat('M') }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $event->title }}</h3>
                                <p class="mt-1 flex items-center gap-1 text-xs text-gray-400">
                                    <x-brand-icon name="clock" class="h-3.5 w-3.5" /> {{ $event->start_at->format('H:i') }}
                                    &middot; {{ $event->location }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-xl bg-white p-6 text-sm text-gray-400 ring-1 ring-gray-100">Belum ada agenda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Guru --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <x-section-heading :title="setting('guru_title', 'Guru & Tenaga Kependidikan')" subtitle="Tenaga pendidik profesional yang mendampingi setiap peserta didik." />
        <div class="grid grid-cols-2 gap-5 sm:grid-cols-4">
            @foreach ($teachers as $teacher)
                <div class="group overflow-hidden rounded-2xl bg-white text-center shadow-sm ring-1 ring-gray-100">
                    <img src="{{ $teacher->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) : asset('images/placeholder.svg') }}"
                         alt="{{ $teacher->name }}" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-gray-900">{{ $teacher->name }}</h3>
                        <p class="mt-1 text-xs text-brand-600">{{ $teacher->position }}</p>
                        <p class="text-xs text-gray-400">{{ $teacher->subject }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Galeri --}}
    <section class="bg-brand-900 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-extrabold text-white sm:text-3xl">{{ setting('galeri_title', 'Galeri Kegiatan') }}</h2>
                    <p class="mt-2 text-sm text-brand-200">Dokumentasi kegiatan belajar dan aktivitas madrasah.</p>
                </div>
                <a href="{{ route('galeri.index') }}" class="text-sm font-semibold text-accent-300 hover:text-accent-200">Semua album &rarr;</a>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <a href="{{ route('galeri.show', $gallery->slug) }}" class="group relative overflow-hidden rounded-2xl">
                        <img src="{{ $gallery->cover ? \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->cover) : asset('images/placeholder.svg') }}"
                             alt="{{ $gallery->title }}" class="h-60 w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-5">
                            <h3 class="font-bold text-white">{{ $gallery->title }}</h3>
                            <p class="text-xs text-gray-200">{{ $gallery->items_count }} item</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Prestasi --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <x-section-heading :title="setting('prestasi_title', 'Prestasi Membanggakan')" subtitle="Capaian siswa kami di berbagai tingkat kompetisi." />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($achievements as $achievement)
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-accent-100 text-accent-700">
                        <x-icon name="trophy" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-4 font-bold leading-snug text-gray-900">{{ $achievement->title }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $achievement->student_name }}</p>
                    <p class="mt-1 text-xs font-semibold text-brand-600">{{ $achievement->level }} &middot; {{ $achievement->year }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="bg-brand-50/60 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading title="Kata Alumni" subtitle="Kesan dan pesan mereka yang telah lulus dari madrasah." />
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <figure class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <x-icon name="quote" class="h-8 w-8 text-brand-300" />
                        <blockquote class="mt-3 text-sm leading-relaxed text-gray-600">{{ $testimonial->message }}</blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <img src="{{ $testimonial->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($testimonial->photo) : asset('images/placeholder.svg') }}"
                                 alt="{{ $testimonial->name }}" class="h-10 w-10 rounded-full object-cover">
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $testimonial->name }}</p>
                                <p class="text-xs text-gray-400">Alumni {{ $testimonial->graduation_year }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA PPDB --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-700 to-brand-900 px-6 py-12 text-center shadow-xl sm:px-12">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-12 -left-8 h-44 w-44 rounded-full bg-accent-400/20"></div>
            <div class="relative mx-auto max-w-2xl">
                <h2 class="text-2xl font-extrabold text-white sm:text-3xl">{{ setting('ppdb_title', 'Penerimaan Peserta Didik Baru') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-brand-100 sm:text-base">{{ setting('ppdb_text') }}</p>
                <a href="{{ route('ppdb.index') }}" class="btn mt-6 bg-accent-400 text-brand-950 hover:bg-accent-300">
                    Daftar Sekarang <x-brand-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- Mitra --}}
    @if ($partners->isNotEmpty())
        <section class="border-t border-gray-100 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="text-center text-xs font-semibold uppercase tracking-widest text-gray-400">Mitra & Kerja Sama</p>
                <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($partners as $partner)
                        <a href="{{ $partner->url ?: '#' }}" target="_blank" rel="noopener" class="flex items-center justify-center rounded-xl bg-white p-4 ring-1 ring-gray-100 grayscale transition hover:grayscale-0">
                            <img src="{{ $partner->logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) : asset('images/placeholder.svg') }}" alt="{{ $partner->name }}" class="h-14 max-w-full object-contain">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
