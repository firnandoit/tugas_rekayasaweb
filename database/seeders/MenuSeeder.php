<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['Beranda', '/', []],
            ['Profil', '#', [
                ['Sejarah', '/profil/sejarah'],
                ['Visi & Misi', '/profil/visi-misi'],
                ['Struktur Organisasi', '/profil/struktur-organisasi'],
            ]],
            ['Berita', '/berita', []],
            ['Guru & Staf', '/guru', []],
            ['Program', '/program', []],
            ['Ekstrakurikuler', '/ekstrakurikuler', []],
            ['Fasilitas', '/fasilitas', []],
            ['Prestasi', '/prestasi', []],
            ['Galeri', '/galeri', []],
            ['Unduhan', '/unduhan', []],
            ['Pengumuman', '/pengumuman', []],
            ['Agenda', '/agenda', []],
            ['PPDB', '/ppdb', []],
            ['Kontak', '/kontak', []],
        ];

        $order = 0;

        foreach ($menus as [$title, $url, $children]) {
            $parent = Menu::updateOrCreate(
                ['title' => $title, 'parent_id' => null],
                ['url' => $url, 'order' => $order++, 'is_active' => true]
            );

            $childOrder = 0;
            foreach ($children as [$childTitle, $childUrl]) {
                Menu::updateOrCreate(
                    ['title' => $childTitle, 'parent_id' => $parent->id],
                    ['url' => $childUrl, 'order' => $childOrder++, 'is_active' => true]
                );
            }
        }
    }
}
