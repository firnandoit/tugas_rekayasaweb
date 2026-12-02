<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Download;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_home_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee(setting('site_name'), false);
    }

    public function test_profile_page_renders(): void
    {
        $page = Page::published()->firstOrFail();

        $this->get(route('profil.show', $page->slug))->assertOk()->assertSee($page->title);
    }

    public function test_news_index_and_detail_render(): void
    {
        $post = Post::published()->firstOrFail();

        $this->get(route('berita.index'))->assertOk()->assertSee($post->title);

        $viewsBefore = $post->views;

        $this->get(route('berita.show', $post->slug))->assertOk()->assertSee($post->title);

        $this->assertSame($viewsBefore + 1, $post->fresh()->views);
    }

    public function test_news_search_filters_results(): void
    {
        $this->get(route('berita.index', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertSee('Tidak ada berita yang cocok');
    }

    public function test_simple_listing_pages_render(): void
    {
        foreach (['guru.index', 'program.index', 'ekstrakurikuler.index', 'fasilitas.index', 'prestasi.index', 'galeri.index', 'unduhan.index', 'pengumuman.index', 'agenda.index', 'ppdb.index', 'ppdb.status', 'kontak.index'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_gallery_detail_renders(): void
    {
        $gallery = Gallery::firstOrFail();

        $this->get(route('galeri.show', $gallery->slug))->assertOk()->assertSee($gallery->title);
    }

    public function test_download_increments_counter(): void
    {
        $download = Download::firstOrFail();
        $before = $download->download_count;

        Storage::disk('public')->put($download->file, 'contoh berkas');

        $this->get(route('unduhan.download', $download))->assertOk();

        $this->assertSame($before + 1, $download->fresh()->download_count);
    }

    public function test_announcement_and_event_detail_render(): void
    {
        $announcement = Announcement::firstOrFail();
        $event = Event::firstOrFail();

        $this->get(route('pengumuman.show', $announcement))->assertOk()->assertSee($announcement->title);
        $this->get(route('agenda.show', $event))->assertOk()->assertSee($event->title);
    }

    public function test_ppdb_status_check_returns_not_found_message_for_unknown_number(): void
    {
        $this->get(route('ppdb.check', ['nisn' => '0000000001', 'no_pendaftaran' => 'TIDAKADA', 'tgl_lahir' => '2011-01-01']))
            ->assertOk()
            ->assertSee('Data pendaftaran tidak ditemukan');
    }

    public function test_ppdb_status_check_finds_registration(): void
    {
        $registration = \App\Models\PpdbRegistration::firstOrFail();

        $this->get(route('ppdb.check', [
            'nisn' => $registration->nisn,
            'no_pendaftaran' => $registration->no_pendaftaran,
            'tgl_lahir' => $registration->tgl_lahir->toDateString(),
        ]))->assertOk()->assertSee($registration->nama);
    }

    public function test_ppdb_status_check_requires_all_three_fields(): void
    {
        $registration = \App\Models\PpdbRegistration::firstOrFail();

        $this->get(route('ppdb.check', [
            'nisn' => $registration->nisn,
            'no_pendaftaran' => $registration->no_pendaftaran,
        ]))->assertOk()
            ->assertSee('Lengkapi NISN, nomor pendaftaran, dan tanggal lahir')
            ->assertDontSee($registration->nama);
    }

    public function test_contact_form_stores_message(): void
    {
        $this->from(route('kontak.index'))->post(route('kontak.store'), [
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'subject' => 'Pertanyaan',
            'message' => 'Apakah pendaftaran masih dibuka?',
        ])->assertRedirect(route('kontak.index'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'pengunjung@example.com']);
    }

    public function test_sitemap_is_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $this->assertStringContainsString('<urlset', $response->getContent());
    }

    public function test_whatsapp_float_link_is_present(): void
    {
        $this->get('/')->assertOk()->assertSee('wa.me', false);
    }
}
