<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Umum
            ['umum', 'site_name', 'Nama Situs', 'MA NU Raden Umar Said', 'text'],
            ['umum', 'tagline', 'Tagline', "Membangun Generasi Qur'ani, Berilmu, dan Berakhlak Mulia", 'text'],
            ['umum', 'footer_text', 'Teks Footer', 'MA NU Raden Umar Said adalah madrasah aliyah swasta di bawah naungan Yayasan Pendidikan Islam Raden Umar Said Kudus. Kami berkomitmen mencetak lulusan yang beriman, bertakwa, dan berprestasi.', 'textarea'],
            ['umum', 'meta_description', 'Meta Description', 'Portal resmi MA NU Raden Umar Said Kudus. Informasi PPDB, berita, profil madrasah, program unggulan, prestasi, dan kegiatan belajar mengajar.', 'textarea'],

            // Tampilan
            ['tampilan', 'logo', 'Logo Madrasah', null, 'image'],
            ['tampilan', 'favicon', 'Favicon', null, 'image'],
            ['tampilan', 'hero_image', 'Gambar Hero Beranda', null, 'image'],
            ['tampilan', 'hero_title', 'Judul Hero', 'Menyiapkan Generasi Qur’ani yang Siap Berkarya', 'text'],
            ['tampilan', 'hero_subtitle', 'Subjudul Hero', 'MA NU Raden Umar Said Kudus menghadirkan pendidikan Islam berkualitas, berakhlak mulia, dan berwawasan global untuk masa depan putra-putri Anda.', 'textarea'],
            ['tampilan', 'hero_button_text', 'Teks Tombol Hero', 'Daftar PPDB Sekarang', 'text'],
            ['tampilan', 'hero_button_url', 'URL Tombol Hero', '/ppdb', 'url'],
            ['tampilan', 'about_image', 'Gambar Sambutan / Tentang', null, 'image'],
            ['tampilan', 'background_page_header', 'Gambar Latar Header Halaman', null, 'image'],
            ['tampilan', 'theme_color', 'Warna Utama', '#047857', 'color'],
            ['tampilan', 'accent_color', 'Warna Aksen', '#f59e0b', 'color'],

            // Beranda
            ['beranda', 'sambutan_title', 'Judul Sambutan', 'Sambutan Kepala Madrasah', 'text'],
            ['beranda', 'sambutan_text', 'Isi Sambutan', "Assalamu'alaikum warahmatullahi wabarakatuh.\n\nSelamat datang di portal resmi MA NU Raden Umar Said Kudus. Madrasah kami hadir sebagai rumah belajar yang menumbuhkan iman, ilmu, dan amal. Kami berkomitmen mendampingi setiap peserta didik untuk berkembang menjadi pribadi yang religius, cerdas, mandiri, dan peduli sesama.\n\nMelalui kurikulum yang seimbang antara ilmu agama dan ilmu umum, serta didukung tenaga pendidik profesional, kami optimistis dapat mencetak generasi yang siap bersaing di era global tanpa kehilangan akar budaya dan nilai keislamannya.", 'textarea'],
            ['beranda', 'sambutan_name', 'Nama Kepala Madrasah', 'Drs. H. Ahmad Fauzi, M.Pd.', 'text'],
            ['beranda', 'sambutan_position', 'Jabatan', 'Kepala Madrasah', 'text'],
            ['beranda', 'sambutan_photo', 'Foto Kepala Madrasah', null, 'image'],
            ['beranda', 'keunggulan_title', 'Judul Seksi Keunggulan', 'Mengapa Memilih Madrasah Kami?', 'text'],
            ['beranda', 'keunggulan_subtitle', 'Subjudul Seksi Keunggulan', 'Empat pilar yang membentuk pengalaman belajar terbaik bagi peserta didik.', 'textarea'],
            ['beranda', 'keunggulan_1_title', 'Keunggulan 1 - Judul', 'Pendidikan Agama yang Kuat', 'text'],
            ['beranda', 'keunggulan_1_desc', 'Keunggulan 1 - Deskripsi', 'Pembelajaran Al-Qur’an, hadis, dan akhlak mulia yang terintegrasi dalam seluruh kegiatan madrasah.', 'textarea'],
            ['beranda', 'keunggulan_1_image', 'Keunggulan 1 - Gambar', null, 'image'],
            ['beranda', 'keunggulan_2_title', 'Keunggulan 2 - Judul', 'Guru Profesional', 'text'],
            ['beranda', 'keunggulan_2_desc', 'Keunggulan 2 - Deskripsi', 'Tenaga pendidik berpengalaman dan bersertifikat yang mendampingi siswa secara personal.', 'textarea'],
            ['beranda', 'keunggulan_2_image', 'Keunggulan 2 - Gambar', null, 'image'],
            ['beranda', 'keunggulan_3_title', 'Keunggulan 3 - Judul', 'Fasilitas Modern', 'text'],
            ['beranda', 'keunggulan_3_desc', 'Keunggulan 3 - Deskripsi', 'Laboratorium, perpustakaan, dan ruang kelas nyaman yang mendukung pembelajaran abad ke-21.', 'textarea'],
            ['beranda', 'keunggulan_3_image', 'Keunggulan 3 - Gambar', null, 'image'],
            ['beranda', 'keunggulan_4_title', 'Keunggulan 4 - Judul', 'Prestasi Berkelanjutan', 'text'],
            ['beranda', 'keunggulan_4_desc', 'Keunggulan 4 - Deskripsi', 'Pembinaan intensif untuk olimpiade, riset, tahfiz, dan kompetisi tingkat nasional.', 'textarea'],
            ['beranda', 'keunggulan_4_image', 'Keunggulan 4 - Gambar', null, 'image'],
            ['beranda', 'berita_title', 'Judul Seksi Berita', 'Berita & Informasi Terbaru', 'text'],
            ['beranda', 'guru_title', 'Judul Seksi Guru', 'Guru & Tenaga Kependidikan', 'text'],
            ['beranda', 'galeri_title', 'Judul Seksi Galeri', 'Galeri Kegiatan Madrasah', 'text'],
            ['beranda', 'prestasi_title', 'Judul Seksi Prestasi', 'Prestasi Membanggakan', 'text'],
            ['beranda', 'ppdb_title', 'Judul Seksi PPDB', 'Penerimaan Peserta Didik Baru', 'text'],
            ['beranda', 'ppdb_text', 'Teks Ajakan PPDB', 'Bergabunglah bersama kami! Pendaftaran peserta didik baru tahun ajaran 2026/2027 telah dibuka. Daftar secara online, mudah, dan tanpa biaya pendaftaran.', 'textarea'],
            ['beranda', 'stat_siswa', 'Statistik - Jumlah Siswa', '850', 'text'],
            ['beranda', 'stat_guru', 'Statistik - Jumlah Guru', '58', 'text'],
            ['beranda', 'stat_prestasi', 'Statistik - Jumlah Prestasi', '120', 'text'],
            ['beranda', 'stat_alumni', 'Statistik - Jumlah Alumni', '3200', 'text'],

            // Profil
            ['profil', 'visi', 'Visi', 'Menjadi madrasah aliyah unggulan yang melahirkan generasi Qur’ani, berilmu, berakhlak mulia, dan berdaya saing global.', 'textarea'],
            ['profil', 'misi', 'Misi', "1. Menyelenggarakan pendidikan yang memadukan ilmu agama dan ilmu umum secara seimbang.\n2. Membina peserta didik agar memiliki akhlak mulia dan kepribadian yang tangguh.\n3. Mengembangkan potensi akademik dan non-akademik melalui pembinaan yang terarah.\n4. Mewujudkan lingkungan belajar yang aman, nyaman, dan menyenangkan.\n5. Membangun kemitraan dengan orang tua, masyarakat, dan lembaga pendidikan lainnya.", 'textarea'],
            ['profil', 'sejarah', 'Sejarah Singkat', 'MA NU Raden Umar Said Kudus didirikan pada tahun 1998 sebagai wujud kepedulian para tokoh Nahdlatul Ulama terhadap pendidikan Islam di Kabupaten Kudus. Berawal dari ruang belajar sederhana, kini madrasah terus berkembang menjadi lembaga pendidikan yang dipercaya masyarakat.', 'textarea'],
            ['profil', 'akreditasi', 'Akreditasi', 'A', 'text'],
            ['profil', 'npsn', 'NPSN', 'K1234567', 'text'],
            ['profil', 'tahun_berdiri', 'Tahun Berdiri', '1998', 'text'],

            // Kontak
            ['kontak', 'alamat', 'Alamat Lengkap', 'Jl. Raden Umar Said No. 1, Kudus, Jawa Tengah 59361', 'textarea'],
            ['kontak', 'telepon', 'Telepon', '(0291) 123456', 'text'],
            ['kontak', 'email', 'Email', 'info@marusrus.sch.id', 'text'],
            ['kontak', 'whatsapp', 'Nomor WhatsApp', '6281234567890', 'text'],
            ['kontak', 'maps_embed', 'Kode Embed Google Maps', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.146!2d110.84!3d-6.80!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNDgnMDAuMCJTIDExMMKwNTAnMjQuMCJF!5e0!3m2!1sid!2sid!4v1700000000000" width="100%" height="400" style="border:0" allowfullscreen loading="lazy"></iframe>', 'textarea'],

            // Sosmed
            ['sosmed', 'facebook', 'Facebook', 'https://facebook.com/', 'url'],
            ['sosmed', 'instagram', 'Instagram', 'https://instagram.com/', 'url'],
            ['sosmed', 'youtube', 'YouTube', 'https://youtube.com/', 'url'],
            ['sosmed', 'tiktok', 'TikTok', 'https://tiktok.com/', 'url'],
        ];

        foreach ($settings as [$group, $key, $label, $value, $type]) {
            Setting::updateOrCreate(['key' => $key], compact('group', 'label', 'value', 'type'));
        }
    }
}
