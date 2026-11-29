<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class SettingUpdateTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPermissions();
        $this->seed(SettingSeeder::class);
    }

    public function test_super_admin_can_update_settings(): void
    {
        $user = $this->userWithRole('Super Admin');

        $response = $this->actingAs($user)->postJson(route('admin.settings.update', 'umum'), [
            'site_name' => 'MA NU Raden Umar Said Kudus',
            'tagline' => 'Tagline baru',
        ]);

        $response->assertOk()->assertJson(['message' => 'Pengaturan berhasil disimpan.']);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'MA NU Raden Umar Said Kudus',
        ]);

        $this->assertSame('MA NU Raden Umar Said Kudus', setting('site_name'));
    }

    public function test_setting_cache_is_flushed_after_update(): void
    {
        $user = $this->userWithRole('Super Admin');

        // Warm the cache with the seeded value.
        $this->assertNotSame('Nilai Baru', setting('tagline'));

        $this->actingAs($user)->postJson(route('admin.settings.update', 'umum'), [
            'tagline' => 'Nilai Baru',
        ])->assertOk();

        Cache::forget('settings.all');

        $this->assertSame('Nilai Baru', Setting::where('key', 'tagline')->value('value'));
    }

    public function test_user_without_permission_cannot_update_settings(): void
    {
        $user = $this->userWithRole('Operator PPDB');

        $this->actingAs($user)
            ->postJson(route('admin.settings.update', 'umum'), ['site_name' => 'Diubah'])
            ->assertForbidden();
    }

    public function test_invalid_color_value_is_rejected(): void
    {
        $user = $this->userWithRole('Super Admin');

        $this->actingAs($user)
            ->postJson(route('admin.settings.update', 'tampilan'), ['theme_color' => 'bukan-warna'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('theme_color');
    }
}
