<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_script_tags_in_post_content_are_removed_when_rendered(): void
    {
        $post = Post::published()->firstOrFail();
        $post->update(['content' => '<p>Isi aman</p><script>alert(1)</script>']);

        $this->get(route('berita.show', $post->slug))
            ->assertOk()
            ->assertSee('<p>Isi aman</p>', false)
            ->assertDontSee('alert(1)');
    }

    public function test_event_handlers_in_content_are_removed_when_rendered(): void
    {
        $post = Post::published()->firstOrFail();
        $post->update(['content' => '<p onclick="alert(1)">Klik saya</p><a href="javascript:alert(2)">Tautan</a>']);

        $html = $this->get(route('berita.show', $post->slug))->assertOk()->getContent();

        $this->assertStringNotContainsString('onclick="alert(1)"', $html);
        $this->assertStringNotContainsString('javascript:alert', $html);
        $this->assertStringContainsString('Klik saya', $html);
    }

    public function test_the_contact_form_has_a_honeypot(): void
    {
        $response = $this->post(route('kontak.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'subject' => 'Promo',
            'message' => 'Beli produk kami',
            'website' => 'http://spam.example.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['email' => 'bot@example.com']);
    }

    public function test_the_contact_form_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Wali Murid',
            'email' => 'wali@example.com',
            'subject' => 'Tanya PPDB',
            'message' => 'Kapan pendaftaran dibuka?',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('kontak.store'), $payload)->assertRedirect();
        }

        $response = $this->from(route('kontak.index'))->post(route('kontak.store'), $payload);

        $response->assertSessionHasErrors('message');
        $this->assertSame(5, ContactMessage::count());
    }

    public function test_basic_security_headers_are_sent(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
