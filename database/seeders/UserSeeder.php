<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@marusrus.sch.id'],
            ['name' => 'Super Admin', 'password' => 'password123', 'is_active' => true, 'email_verified_at' => now()]
        );
        $superAdmin->syncRoles(['Super Admin']);

        $admin = User::updateOrCreate(
            ['email' => 'admin2@marusrus.sch.id'],
            ['name' => 'Admin Madrasah', 'password' => 'password123', 'is_active' => true, 'email_verified_at' => now()]
        );
        $admin->syncRoles(['Admin']);

        $berita = User::updateOrCreate(
            ['email' => 'berita@marusrus.sch.id'],
            ['name' => 'Operator Berita', 'password' => 'password123', 'is_active' => true, 'email_verified_at' => now()]
        );
        $berita->syncRoles(['Operator Berita']);

        $ppdb = User::updateOrCreate(
            ['email' => 'ppdb@marusrus.sch.id'],
            ['name' => 'Operator PPDB', 'password' => 'password123', 'is_active' => true, 'email_verified_at' => now()]
        );
        $ppdb->syncRoles(['Operator PPDB']);

        $guru = User::updateOrCreate(
            ['email' => 'guru@marusrus.sch.id'],
            ['name' => 'Guru Contoh', 'password' => 'password123', 'is_active' => true, 'email_verified_at' => now()]
        );
        $guru->syncRoles(['Guru']);
    }
}
