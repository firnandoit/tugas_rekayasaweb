<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const MODULES = [
        'post' => 'Berita',
        'category' => 'Kategori',
        'page' => 'Halaman',
        'slider' => 'Slider',
        'menu' => 'Menu Navigasi',
        'announcement' => 'Pengumuman',
        'event' => 'Agenda',
        'teacher' => 'Guru & Staf',
        'program' => 'Program',
        'extracurricular' => 'Ekstrakurikuler',
        'facility' => 'Fasilitas',
        'achievement' => 'Prestasi',
        'gallery' => 'Galeri',
        'download' => 'Unduhan',
        'partner' => 'Mitra',
        'testimonial' => 'Testimoni',
        'ppdb' => 'PPDB',
        'message' => 'Pesan Kontak',
        'user' => 'Pengguna',
        'role' => 'Role',
    ];

    public const ACTIONS = ['view', 'create', 'edit', 'delete'];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (array_keys(self::MODULES) as $module) {
            foreach (self::ACTIONS as $action) {
                Permission::findOrCreate("{$module}.{$action}", 'web');
            }
        }

        Permission::findOrCreate('setting.update', 'web');
        Permission::findOrCreate('dashboard.view', 'web');
        Permission::findOrCreate('activity.view', 'web');

        $all = Permission::pluck('name')->all();
        $withoutRoleAndUserDelete = array_values(array_filter(
            $all,
            fn (string $name) => ! str_starts_with($name, 'role.') && $name !== 'user.delete'
        ));

        $roles = [
            'Super Admin' => $all,
            'Admin' => $withoutRoleAndUserDelete,
            'Operator Berita' => $this->forModules(['post', 'category', 'announcement', 'event', 'gallery']),
            'Operator PPDB' => $this->forModules(['ppdb', 'message']),
            'Guru' => ['dashboard.view', 'post.view', 'post.create', 'post.edit', 'post.delete'],
        ];

        foreach ($roles as $name => $permissions) {
            Role::findOrCreate($name, 'web')->syncPermissions($permissions);
        }
    }

    private function forModules(array $modules): array
    {
        $permissions = ['dashboard.view'];

        foreach ($modules as $module) {
            foreach (self::ACTIONS as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }

        return $permissions;
    }
}
