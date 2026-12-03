<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->actingAs(User::where('email', 'admin@marusrus.sch.id')->firstOrFail());
    }

    public function test_every_admin_screen_renders(): void
    {
        $routes = [
            'admin.dashboard',
            'admin.posts.index',
            'admin.ppdb-registrations.index',
            'admin.messages.index',
            'admin.users.index',
            'admin.roles.index',
            'admin.activity.index',
            'admin.settings.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_table_rows_carry_the_labels_the_mobile_card_layout_needs(): void
    {
        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('table-admin-wrap', false)
            ->assertSee('data-label="Nama"', false)
            ->assertSee('data-label="Email"', false)
            ->assertSee('data-label=""', false);
    }

    public function test_the_wide_ppdb_table_switches_to_cards_earlier(): void
    {
        $this->get(route('admin.ppdb-registrations.index'))
            ->assertOk()
            ->assertSee('table-admin--xwide', false)
            ->assertSee('data-label="No. Daftar"', false)
            ->assertSee('data-label="Periode"', false);
    }

    public function test_the_sidebar_marks_the_current_page_and_has_a_label(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Navigasi admin"', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_the_mobile_menu_controls_are_labelled(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Buka menu navigasi"', false)
            ->assertSee('aria-label="Tutup menu"', false);
    }
}
