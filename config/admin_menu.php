<?php

return [
    [
        'label' => null,
        'items' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home', 'permission' => 'dashboard.view'],
        ],
    ],
    [
        'label' => 'Konten',
        'items' => [
            ['label' => 'Berita', 'route' => 'admin.posts.index', 'icon' => 'news', 'permission' => 'post.view'],
            ['label' => 'Kategori', 'route' => 'admin.categories.index', 'icon' => 'tag', 'permission' => 'category.view'],
            ['label' => 'Halaman', 'route' => 'admin.pages.index', 'icon' => 'page', 'permission' => 'page.view'],
            ['label' => 'Slider', 'route' => 'admin.sliders.index', 'icon' => 'image', 'permission' => 'slider.view'],
            ['label' => 'Menu Navigasi', 'route' => 'admin.menus.index', 'icon' => 'menu', 'permission' => 'menu.view'],
            ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'megaphone', 'permission' => 'announcement.view'],
            ['label' => 'Agenda', 'route' => 'admin.events.index', 'icon' => 'calendar', 'permission' => 'event.view'],
        ],
    ],
    [
        'label' => 'Profil Madrasah',
        'items' => [
            ['label' => 'Guru & Staf', 'route' => 'admin.teachers.index', 'icon' => 'users', 'permission' => 'teacher.view'],
            ['label' => 'Program', 'route' => 'admin.programs.index', 'icon' => 'book', 'permission' => 'program.view'],
            ['label' => 'Ekstrakurikuler', 'route' => 'admin.extracurriculars.index', 'icon' => 'star', 'permission' => 'extracurricular.view'],
            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'building', 'permission' => 'facility.view'],
            ['label' => 'Prestasi', 'route' => 'admin.achievements.index', 'icon' => 'trophy', 'permission' => 'achievement.view'],
            ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'quote', 'permission' => 'testimonial.view'],
            ['label' => 'Galeri', 'route' => 'admin.galleries.index', 'icon' => 'gallery', 'permission' => 'gallery.view'],
            ['label' => 'Unduhan', 'route' => 'admin.downloads.index', 'icon' => 'download', 'permission' => 'download.view'],
            ['label' => 'Mitra', 'route' => 'admin.partners.index', 'icon' => 'handshake', 'permission' => 'partner.view'],
        ],
    ],
    [
        'label' => 'PPDB',
        'items' => [
            ['label' => 'Periode PPDB', 'route' => 'admin.ppdb-periods.index', 'icon' => 'calendar', 'permission' => 'ppdb.view'],
            ['label' => 'Pendaftar', 'route' => 'admin.ppdb-registrations.index', 'icon' => 'clipboard', 'permission' => 'ppdb.view'],
        ],
    ],
    [
        'label' => 'Interaksi',
        'items' => [
            ['label' => 'Pesan Kontak', 'route' => 'admin.messages.index', 'icon' => 'mail', 'permission' => 'message.view'],
        ],
    ],
    [
        'label' => 'Sistem',
        'items' => [
            ['label' => 'Pengaturan Situs', 'route' => 'admin.settings.index', 'icon' => 'settings', 'permission' => 'setting.update'],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'user', 'permission' => 'user.view'],
            ['label' => 'Role & Permission', 'route' => 'admin.roles.index', 'icon' => 'shield', 'permission' => 'role.view'],
            ['label' => 'Log Aktivitas', 'route' => 'admin.activity.index', 'icon' => 'history', 'permission' => 'activity.view'],
        ],
    ],
];
