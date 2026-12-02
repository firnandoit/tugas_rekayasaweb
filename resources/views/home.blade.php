@extends('layouts.public')

@section('meta_title', setting('site_name', config('app.name')) . ' | ' . setting('tagline', ''))
@section('meta_description', setting('meta_description'))

@section('content')
    {{-- Hero --}}
    @if ($sliders->isNotEmpty())
        <section class="relative bg-brand-950"
                 x-data="{
                     active: 0,
                     total: {{ $sliders->count() }},
                     timer: null,
                     start() {
                         this.stop();
                         this.timer = setInterval(() => { this.active = (this.active + 1) % this.total }, 6500);
                     },
                     stop() {
                         clearInterval(this.timer);
                         this.timer = null;
                     },
                     go(index) {
                         this.active = index;
                         this.start();
                     },
                 }"
                 x-init="start()"
                 @mouseenter="stop()"
                 @mouseleave="start()"
                 @focusin="stop()"
                 @focusout="if (! $el.contains($event.relatedTarget)) start()">
            <div class="relative h-[480px] overflow-hidden sm:h-[560px]">
                @foreach ($sliders as $index => $slider)
                    <div x-show="active === {{ $index }}"
                         @if ($index !== 0) x-cloak @endif
                         x-transition:enter="transition-opacity ease-out duration-300 delay-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition-opacity ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute inset-0">
                        <img src="{{ $slider->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($slider->image) : setting_image('hero_image') }}"
                             alt="{{ $slider->title }}"
                             loading="eager"
                             fetchpriority="{{ $index === 0 ? 'high' : 'low' }}"
                             class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/75 to-brand-900/30"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/80 via-transparent to-transparent"></div>
                        <div class="absolute inset-0">
                            <div class="mx-auto flex h-full max-w-7xl flex-col justify-center px-4 pb-12 sm:px-6 lg:px-8">
                                <p class="font-arabic text-2xl text-accent-300">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                                <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ $slider->title }}</h1>
                                @if ($slider->subtitle)
                                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-brand-100 sm:text-base">{{ $slider->subtitle }}</p>
                                @endif
                                @if ($slider->link)
                                    <div class="mt-7 flex flex-wrap gap-3">
                                        <a href="{{ url($slider->link) }}" class="btn-primary">Selengkapnya</a>
                                        <a href="{{ route('kontak.index') }}" class="btn bg-white/10 text-white ring-1 ring-white/40 hover:bg-white/20">Hubungi Kami</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="absolute bottom-14 left-1/2 z-10 flex -translate-x-1/2 gap-0.5">
                @foreach ($sliders as $index => $slider)
                    <button type="button" @click="go({{ $index }})"
                            class="flex h-11 w-11 items-center justify-center"
                            aria-label="Slide {{ $index + 1 }}">
                        <span :class="active === {{ $index }} ? 'w-8 bg-white' : 'w-2.5 bg-white/50'"
                              class="h-2.5 rounded-full transition-all"></span>
                    </button>
                @endforeach
            </div>
        </section>
    @else
        <section class="relative overflow-hidden bg-brand-900">
            <img src="{{ setting_image('hero_image') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-900/80 to-brand-800/40"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-24 sm:px-6 sm:py-32 lg:px-8">
                <p class="font-arabic text-2xl text-accent-300">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ setting('hero_title') }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-brand-100 sm:text-base">{{ setting('hero_subtitle') }}</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ url(setting('hero_button_url', '/ppdb')) }}" class="btn-primary">{{ setting('hero_button_text', 'Daftar PPDB') }}</a>
                    <a href="{{ route('profil.show', 'sejarah') }}" class="btn bg-white/10 text-white ring-1 ring-white/40 hover:bg-white/20">Tentang Madrasah</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Statistik --}}
    <section class="relative z-10 mx-auto -mt-10 max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-y-5 rounded-2xl bg-white p-5 shadow-xl shadow-brand-950/5 ring-1 ring-gray-100 sm:grid-cols-4 sm:divide-x sm:divide-gray-100 sm:p-6">
            @foreach ([
                ['stat_siswa', 'Siswa Aktif'],
                ['stat_guru', 'Guru & Staf'],
                ['stat_prestasi', 'Prestasi'],
                ['stat_alumni', 'Alumni'],
            ] as [$key, $label])
                <div class="text-center">
                    <p class="text-2xl font-extrabold tabular-nums text-brand-700 sm:text-3xl">{{ setting($key, '0') }}</p>
                    <p class="mt-1 text-xs font-medium text-gray-500 sm:text-sm">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Sambutan --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="relative">
                <img src="{{ setting_image('sambutan_photo') }}" alt="{{ setting('sambutan_name') }}"
                     loading="lazy"
                     class="h-[380px] w-full rounded-2xl object-cover shadow-lg sm:h-[440px]">
            </div>
            <div>
                <p class="text-sm font-semibold text-brand-700">{{ setting('sambutan_title') }}</p>
                <h2 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-3xl">Membangun Generasi Qur'ani dan Berprestasi</h2>
                <div class="prose-content mt-4 text-sm sm:text-base">{!! nl2br(e(setting('sambutan_text'))) !!}</div>
                <div class="mt-7">
                    <p class="font-bold text-gray-900">{{ setting('sambutan_name') }}</p>
                    <p class="text-sm text-gray-500">{{ setting('sambutan_position') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    @php
        $hasKeunggulan = collect(range(1, 4))->contains(fn ($i) => filled(setting('keunggulan_'.$i.'_title')));
    @endphp
    <section class="bg-brand-50/60 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
             x-data="{
                 atStart: true,
                 atEnd: false,
                 sync(el) {
                     this.atStart = el.scrollLeft <= 4;
                     this.atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4;
                 }
             }"
             x-init="sync($refs.rail); $nextTick(() => sync($refs.rail))"
             @resize.window.debounce.150ms="sync($refs.rail)">

            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">{{ setting('keunggulan_title', 'Mengapa Memilih Kami') }}</h2>
                    @if (setting('keunggulan_subtitle'))
                        <p class="mt-2 text-sm leading-relaxed text-gray-600 sm:text-base">{{ setting('keunggulan_subtitle') }}</p>
                    @endif
                </div>
                <div class="flex shrink-0 gap-2">
                    <button type="button"
                            @click="$refs.rail.scrollBy({ left: -$refs.rail.clientWidth * 0.85, behavior: 'smooth' })"
                            :disabled="atStart"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition hover:border-brand-300 hover:text-brand-700 disabled:cursor-not-allowed disabled:opacity-40"
                            aria-label="Geser keunggulan ke kiri">
                        <x-brand-icon name="chevron-left" class="h-5 w-5" />
                    </button>
                    <button type="button"
                            @click="$refs.rail.scrollBy({ left: $refs.rail.clientWidth * 0.85, behavior: 'smooth' })"
                            :disabled="atEnd"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition hover:border-brand-300 hover:text-brand-700 disabled:cursor-not-allowed disabled:opacity-40"
                            aria-label="Geser keunggulan ke kanan">
                        <x-brand-icon name="chevron-right" class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div x-ref="rail"
                 @scroll.debounce.100ms="sync($el)"
                 tabindex="0"
                 role="region"
                 aria-label="{{ setting('keunggulan_title', 'Mengapa Memilih Kami') }}"
                 class="-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-3 pt-1 scrollbar-none scroll-px-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 sm:mx-0 sm:px-0">
                @if ($hasKeunggulan)
                    @foreach (range(1, 4) as $i)
                        @if (setting('keunggulan_'.$i.'_title'))
                            <article class="group flex w-[82%] shrink-0 snap-start flex-col overflow-hidden rounded-xl bg-white ring-1 ring-gray-200/80 transition sm:w-[46%] lg:w-[30%]">
                                <div class="h-40 overflow-hidden">
                                    <img src="{{ setting_image('keunggulan_'.$i.'_image') }}"
                                         alt="{{ setting('keunggulan_'.$i.'_title') }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>
                                <div class="flex flex-1 flex-col p-5">
                                    <p class="text-xs font-bold tracking-widest text-brand-700">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</p>
                                    <h3 class="mt-2 font-bold text-gray-900">{{ setting('keunggulan_'.$i.'_title') }}</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ setting('keunggulan_'.$i.'_desc') }}</p>
                                </div>
                            </article>
                        @endif
                    @endforeach
                @else
                    <p class="w-full rounded-xl bg-white p-8 text-center text-sm text-gray-500 ring-1 ring-gray-200/80">Belum ada data keunggulan.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Berita --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <x-section-heading :title="setting('berita_title', 'Berita Terbaru')" align="left" />
            <a href="{{ route('berita.index') }}" class="mb-8 text-sm font-semibold text-brand-700 hover:underline">Semua berita</a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @forelse ($posts as $post)
                <article class="group overflow-hidden rounded-xl bg-white ring-1 ring-gray-200/80 transition hover:ring-brand-200">
                    <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                        <img src="{{ $post->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) : asset('images/placeholder.svg') }}"
                             alt="{{ $post->title }}"
                             loading="lazy"
                             class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    <div class="p-5">
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span class="badge bg-brand-50 text-brand-700">{{ $post->category?->name ?? 'Umum' }}</span>
                            <span>{{ tanggal_id($post->published_at) }}</span>
                        </div>
                        <h3 class="mt-3 line-clamp-2 font-bold leading-snug text-gray-900">
                            <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-brand-700">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ $post->excerpt }}</p>
                        <a href="{{ route('berita.show', $post->slug) }}" class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-brand-700 hover:underline">
                            Baca selengkapnya
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-3 rounded-xl bg-gray-50 p-8 text-center text-sm text-gray-500">Belum ada berita.</p>
            @endforelse
        </div>
    </section>

    {{-- Pengumuman & Agenda --}}
    <section class="bg-gray-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-xl font-extrabold tracking-tight text-gray-900">Pengumuman</h2>
                    <a href="{{ route('pengumuman.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('pengumuman.show', $announcement) }}" class="flex gap-4 rounded-xl bg-white p-4 ring-1 ring-gray-200/80 transition hover:ring-brand-200">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-brand-icon name="clock" class="h-5 w-5" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-gray-500">{{ strip_tags($announcement->content) }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $announcement->start_date ? tanggal_id($announcement->start_date) : '' }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-xl bg-white p-6 text-sm text-gray-500 ring-1 ring-gray-200/80">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-xl font-extrabold tracking-tight text-gray-900">Agenda Mendatang</h2>
                    <a href="{{ route('agenda.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($events as $event)
                        <a href="{{ route('agenda.show', $event) }}" class="flex gap-4 rounded-xl bg-white p-4 ring-1 ring-gray-200/80 transition hover:ring-brand-200">
                            <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-brand-700 text-white">
                                <span class="text-lg font-extrabold leading-none">{{ $event->start_at->format('d') }}</span>
                                <span class="text-[10px] uppercase">{{ $event->start_at->translatedFormat('M') }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $event->title }}</h3>
                                <p class="mt-1 flex items-center gap-1 text-xs text-gray-500">
                                    <x-brand-icon name="clock" class="h-3.5 w-3.5" /> {{ $event->start_at->format('H:i') }}
                                    &middot; {{ $event->location }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-xl bg-white p-6 text-sm text-gray-500 ring-1 ring-gray-200/80">Belum ada agenda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Guru --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-heading :title="setting('guru_title', 'Guru & Tenaga Kependidikan')" subtitle="Tenaga pendidik profesional yang mendampingi setiap peserta didik." align="left" />
        <div class="grid grid-cols-2 gap-5 sm:grid-cols-4">
            @forelse ($teachers as $teacher)
                <div class="group overflow-hidden rounded-xl bg-white text-center ring-1 ring-gray-200/80">
                    <img src="{{ $teacher->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) : asset('images/placeholder.svg') }}"
                         alt="{{ $teacher->name }}"
                         loading="lazy"
                         class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-gray-900">{{ $teacher->name }}</h3>
                        <p class="mt-1 text-xs text-brand-700">{{ $teacher->position }}</p>
                        <p class="text-xs text-gray-500">{{ $teacher->subject }}</p>
                    </div>
                </div>
            @empty
                <p class="col-span-2 rounded-xl bg-gray-50 p-8 text-center text-sm text-gray-500 sm:col-span-4">Belum ada data guru.</p>
            @endforelse
        </div>
    </section>

    {{-- Galeri --}}
    <section class="bg-brand-900 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ setting('galeri_title', 'Galeri Kegiatan') }}</h2>
                    <p class="mt-2 text-sm text-brand-200">Dokumentasi kegiatan belajar dan aktivitas madrasah.</p>
                </div>
                <a href="{{ route('galeri.index') }}" class="text-sm font-semibold text-accent-300 hover:text-accent-200">Semua album</a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                @forelse ($galleries as $gallery)
                    <a href="{{ route('galeri.show', $gallery->slug) }}" class="group relative overflow-hidden rounded-xl">
                        <img src="{{ $gallery->cover ? \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->cover) : asset('images/placeholder.svg') }}"
                             alt="{{ $gallery->title }}"
                             loading="lazy"
                             class="h-44 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-60">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5">
                            <h3 class="text-sm font-bold text-white sm:text-base">{{ $gallery->title }}</h3>
                            <p class="text-xs text-gray-200">{{ $gallery->items_count }} item</p>
                        </div>
                    </a>
                @empty
                    <p class="col-span-2 rounded-xl bg-white/5 p-8 text-center text-sm text-brand-200 lg:col-span-3">Belum ada album galeri.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Prestasi --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
             x-data="{
                 atStart: true,
                 atEnd: false,
                 sync(el) {
                     this.atStart = el.scrollLeft <= 4;
                     this.atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4;
                 }
             }"
             x-init="sync($refs.rail); $nextTick(() => sync($refs.rail))"
             @resize.window.debounce.150ms="sync($refs.rail)">

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">{{ setting('prestasi_title', 'Prestasi Membanggakan') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-500 sm:text-base">Capaian siswa kami di berbagai tingkat kompetisi.</p>
            </div>
            <div class="flex shrink-0 gap-2">
                <button type="button"
                        @click="$refs.rail.scrollBy({ left: -$refs.rail.clientWidth * 0.85, behavior: 'smooth' })"
                        :disabled="atStart"
                        class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition hover:border-brand-300 hover:text-brand-700 disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Geser prestasi ke kiri">
                    <x-brand-icon name="chevron-left" class="h-5 w-5" />
                </button>
                <button type="button"
                        @click="$refs.rail.scrollBy({ left: $refs.rail.clientWidth * 0.85, behavior: 'smooth' })"
                        :disabled="atEnd"
                        class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition hover:border-brand-300 hover:text-brand-700 disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Geser prestasi ke kanan">
                    <x-brand-icon name="chevron-right" class="h-5 w-5" />
                </button>
            </div>
        </div>

        <div x-ref="rail"
             @scroll.debounce.100ms="sync($el)"
             tabindex="0"
             role="region"
             aria-label="{{ setting('prestasi_title', 'Prestasi Membanggakan') }}"
             class="-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-3 pt-1 scrollbar-none scroll-px-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 sm:mx-0 sm:px-0">
            @forelse ($achievements as $achievement)
                <article class="flex w-[82%] shrink-0 snap-start flex-col rounded-xl bg-white p-5 ring-1 ring-gray-200/80 sm:w-[46%] lg:w-[30%]">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-accent-100 text-accent-700">
                            <x-icon name="trophy" class="h-5 w-5" />
                        </div>
                        <span class="text-xs font-semibold tabular-nums text-gray-500">{{ $achievement->year }}</span>
                    </div>
                    <h3 class="mt-4 font-bold leading-snug text-gray-900">{{ $achievement->title }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $achievement->student_name }}</p>
                    <p class="mt-auto pt-3 text-xs font-semibold text-brand-700">{{ $achievement->level }}</p>
                </article>
            @empty
                <p class="w-full rounded-xl bg-gray-50 p-8 text-center text-sm text-gray-500">Belum ada prestasi.</p>
            @endforelse
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="bg-brand-50/60 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading title="Kata Alumni" subtitle="Kesan dan pesan mereka yang telah lulus dari madrasah." align="left" />
            <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-3">
                @forelse ($testimonials as $testimonial)
                    <figure class="rounded-xl bg-white p-6 ring-1 ring-gray-200/80">
                        <x-icon name="quote" class="h-8 w-8 text-brand-300" />
                        <blockquote class="mt-3 text-sm leading-relaxed text-gray-600">{{ $testimonial->message }}</blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <img src="{{ $testimonial->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($testimonial->photo) : asset('images/placeholder.svg') }}"
                                 alt="{{ $testimonial->name }}"
                                 loading="lazy"
                                 class="h-10 w-10 rounded-full object-cover">
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $testimonial->name }}</p>
                                <p class="text-xs text-gray-500">Alumni {{ $testimonial->graduation_year }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @empty
                    <p class="rounded-xl bg-white p-8 text-center text-sm text-gray-500 ring-1 ring-gray-200/80 sm:col-span-2 md:col-span-3">Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA PPDB --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="grid gap-6 rounded-2xl bg-brand-900 p-8 sm:p-10 lg:grid-cols-[1fr_auto] lg:items-center">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ setting('ppdb_title', 'Penerimaan Peserta Didik Baru') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-brand-100 sm:text-base">{{ setting('ppdb_text') }}</p>
            </div>
            <a href="{{ route('ppdb.index') }}" class="btn bg-accent-400 text-brand-950 hover:bg-accent-300">
                Daftar Sekarang
            </a>
        </div>
    </section>

    {{-- Mitra --}}
    @if ($partners->isNotEmpty())
        <section class="border-t border-gray-100 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="text-center text-xs font-semibold uppercase tracking-widest text-gray-500">Mitra & Kerja Sama</p>
                <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($partners as $partner)
                        @if ($partner->url)
                            <a href="{{ $partner->url }}" target="_blank" rel="noopener"
                               class="flex items-center justify-center rounded-xl bg-white p-4 ring-1 ring-gray-200/80 grayscale transition hover:grayscale-0">
                                <img src="{{ $partner->logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) : asset('images/placeholder.svg') }}"
                                     alt="{{ $partner->name }}"
                                     loading="lazy"
                                     class="h-14 max-w-full object-contain">
                            </a>
                        @else
                            <div class="flex items-center justify-center rounded-xl bg-white p-4 ring-1 ring-gray-200/80">
                                <img src="{{ $partner->logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) : asset('images/placeholder.svg') }}"
                                     alt="{{ $partner->name }}"
                                     loading="lazy"
                                     class="h-14 max-w-full object-contain">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
