<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPermissions();
    }

    public function test_super_admin_can_open_every_admin_module(): void
    {
        $superAdmin = $this->userWithRole('Super Admin');

        $this->actingAs($superAdmin)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.settings.index'))->assertOk();
    }

    public function test_operator_ppdb_cannot_manage_posts(): void
    {
        $operator = $this->userWithRole('Operator PPDB');

        $this->actingAs($operator)->get(route('admin.posts.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('admin.ppdb-registrations.index'))->assertOk();
    }

    public function test_admin_cannot_manage_roles_or_delete_users(): void
    {
        $admin = $this->userWithRole('Admin');

        $this->actingAs($admin)->get(route('admin.roles.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();
        $this->assertFalse($admin->can('user.delete'));
        $this->assertTrue($admin->can('user.edit'));
    }

    public function test_operator_berita_has_limited_modules(): void
    {
        $operator = $this->userWithRole('Operator Berita');

        $this->assertTrue($operator->can('post.create'));
        $this->assertTrue($operator->can('gallery.view'));
        $this->assertFalse($operator->can('teacher.view'));
        $this->assertFalse($operator->can('setting.update'));
    }

    public function test_sidebar_only_lists_permitted_menus(): void
    {
        $operator = $this->userWithRole('Operator PPDB');

        $response = $this->actingAs($operator)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Pendaftar');
        $response->assertDontSee('Pengaturan Situs');
    }
}
