<?php

namespace Tests\Feature\Admin;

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

        foreach (['admin.posts.create', 'admin.users.create', 'admin.roles.create'] as $routeName) {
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
}
