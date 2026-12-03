@extends('layouts.public')

@section('meta_title', 'Kontak — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Hubungi ' . setting('site_name', config('app.name')) . ' melalui telepon, email, atau formulir kontak.')

@section('content')
    <x-page-header title="Hubungi Kami" subtitle="Kami siap membantu Anda. Kirimkan pertanyaan atau saran melalui formulir di bawah." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_380px]">
            <div class="card p-6 sm:p-8">
                <h2 class="text-xl font-extrabold text-gray-900">Kirim Pesan</h2>
                <p class="mt-1 text-sm text-gray-500">Kami akan membalas pesan Anda secepat mungkin pada hari kerja.</p>

                @if (session('status'))
                    <div class="mt-4 rounded-lg bg-green-50 p-4 text-sm font-medium text-green-700">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('kontak.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div class="pointer-events-none absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="name">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="input" required>
                        </div>
                        <div>
                            <label class="label" for="email">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="input" required>
                        </div>
                    </div>
                    <div>
                        <label class="label" for="subject">Subjek <span class="text-red-500">*</span></label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="input" required>
                    </div>
                    <div>
                        <label class="label" for="message">Pesan <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="6" class="input" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary">Kirim Pesan</button>
                </form>
            </div>

            <aside class="space-y-6">
                <div class="card p-6">
                    <h3 class="font-bold text-gray-900">Informasi Kontak</h3>
                    <ul class="mt-4 space-y-4 text-sm">
                        <li class="flex gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-brand-icon name="map" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="font-semibold text-gray-700">Alamat</p>
                                <p class="text-gray-500">{{ setting('alamat') }}</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-brand-icon name="phone" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="font-semibold text-gray-700">Telepon</p>
                                <p class="text-gray-500">{{ setting('telepon') }}</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-brand-icon name="mail" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="font-semibold text-gray-700">Email</p>
                                <p class="text-gray-500">{{ setting('email') }}</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <x-brand-icon name="whatsapp" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="font-semibold text-gray-700">WhatsApp</p>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '')) }}" target="_blank" rel="noopener"
                                   class="text-brand-700 hover:underline">{{ setting('whatsapp') }}</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>

        @if (setting('maps_embed'))
            <div class="mt-8 overflow-hidden rounded-2xl shadow-sm ring-1 ring-gray-100">
                {!! setting('maps_embed') !!}
            </div>
        @endif
    </section>
@endsection
