<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\PpdbPeriod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_super_admin_can_render_every_admin_page(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = $this->userWithRole('Super Admin');

        $routes = [
            'admin.dashboard',
            'admin.posts.index',
            'admin.categories.index',
            'admin.pages.index',
            'admin.sliders.index',
            'admin.menus.index',
            'admin.announcements.index',
            'admin.events.index',
            'admin.teachers.index',
            'admin.programs.index',
            'admin.extracurriculars.index',
            'admin.facilities.index',
            'admin.achievements.index',
            'admin.testimonials.index',
            'admin.galleries.index',
            'admin.downloads.index',
            'admin.partners.index',
            'admin.ppdb-periods.index',
            'admin.ppdb-registrations.index',
            'admin.messages.index',
            'admin.settings.index',
            'admin.users.index',
            'admin.roles.index',
            'admin.activity.index',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($user)->get(route($routeName))->assertOk();
        }
    }

    public function test_create_forms_render_inside_modal_partial(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = $this->userWithRole('Super Admin');

        foreach ([
            'admin.posts.create',
            'admin.categories.create',
            'admin.pages.create',
            'admin.galleries.create',
            'admin.users.create',
            'admin.roles.create',
        ] as $routeName) {
            $this->actingAs($user)
                ->get(route($routeName), ['X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk();
        }
    }

    public function test_table_partial_response_omits_layout(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = $this->userWithRole('Super Admin');

        $response = $this->actingAs($user)
            ->get(route('admin.posts.index', ['partial' => 1]));

        $response->assertOk();
        $response->assertDontSee('<!DOCTYPE html>', false);
        $response->assertSee('table-admin', false);
    }

    public function test_slug_based_crud_edit_links_use_numeric_ids(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = $this->userWithRole('Super Admin');

        $records = [
            'admin.posts' => Post::firstOrFail(),
            'admin.categories' => Category::firstOrFail(),
            'admin.pages' => Page::firstOrFail(),
            'admin.galleries' => Gallery::firstOrFail(),
        ];

        foreach ($records as $route => $record) {
            $this->actingAs($user)
                ->get(route($route.'.index'))
                ->assertOk()
                ->assertSee(route($route.'.edit', $record->getKey()), false);

            $this->actingAs($user)
                ->get(route($route.'.edit', $record->getKey()), ['X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk();
        }
    }

    public function test_ppdb_filter_partial_includes_period_options(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = $this->userWithRole('Super Admin');
        $period = PpdbPeriod::firstOrFail();

        $this->actingAs($user)
            ->get(route('admin.ppdb-registrations.index', [
                'partial' => 1,
                'status' => 'baru',
                'period_id' => $period->id,
            ]))
            ->assertOk()
            ->assertSee('Semua periode')
            ->assertSee($period->name);
    }
}
