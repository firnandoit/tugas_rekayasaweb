<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_unknown_url_shows_the_custom_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_a_user_without_permission_sees_the_custom_403_page(): void
    {
        $this->seed();

        $guru = User::where('email', 'guru@marusrus.sch.id')->firstOrFail();

        $this->actingAs($guru)
            ->get(route('admin.users.index'))
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }

    public function test_every_error_page_renders_standalone(): void
    {
        // Halaman error tidak boleh bergantung pada layout publik yang membaca
        // database (menu, pengaturan situs) — kalau database mati, halaman ini
        // tetap harus tampil.
        foreach (['401', '403', '404', '419', '429', '500', '503'] as $code) {
            $html = view("errors.{$code}")->render();

            $this->assertStringContainsString("Error {$code}", $html);
            $this->assertStringNotContainsString('site-preloader', $html);
            $this->assertStringNotContainsString('@vite', $html);
        }
    }
}
