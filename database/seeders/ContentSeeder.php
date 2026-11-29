<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Slider;
use App\Models\Tag;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'admin@marusrus.sch.id')->first() ?? User::first();

        $categories = collect(['Berita Madrasah', 'Prestasi', 'Pengumuman', 'Kegiatan'])
            ->map(fn ($name) => Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]));

        $tags = collect(['PPDB', 'Tahfiz', 'Olimpiade', 'Ekstrakurikuler'])
            ->map(fn ($name) => Tag::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]));

        $posts = [
            [
                'title' => 'Pendaftaran PPDB 2026/2027 Resmi Dibuka',
                'category' => 'Pengumuman',
                'excerpt' => 'Pendaftaran peserta didik baru MA NU Raden Umar Said Kudus tahun ajaran 2026/2027 resmi dibuka secara online.',
                'content' => '<p>MA NU Raden Umar Said Kudus resmi membuka pendaftaran peserta didik baru (PPDB) tahun ajaran 2026/2027. Pendaftaran dilakukan secara online melalui portal resmi madrasah.</p><p>Calon peserta didik dapat mengisi formulir, mengunggah berkas, dan memantau status pendaftaran kapan saja. Panitia membuka dua gelombang pendaftaran dengan kuota terbatas.</p><p>Informasi lebih lanjut dapat diperoleh melalui panitia PPDB di nomor WhatsApp resmi madrasah.</p>',
                'tags' => ['PPDB'],
                'days' => 2,
                'views' => 245,
            ],
            [
                'title' => 'Siswa Madrasah Raih Juara Olimpiade Matematika Tingkat Kabupaten',
                'category' => 'Prestasi',
                'excerpt' => 'Tim olimpiade matematika MA NU Raden Umar Said berhasil meraih juara pertama tingkat Kabupaten Kudus.',
                'content' => '<p>Kabar membanggakan datang dari tim olimpiade matematika madrasah. Setelah melalui babak penyisihan dan final, salah satu siswa berhasil meraih juara pertama tingkat Kabupaten Kudus.</p><p>Prestasi ini merupakan hasil pembinaan rutin yang dilakukan oleh guru pembimbing bersama dukungan penuh madrasah.</p>',
                'tags' => ['Olimpiade'],
                'days' => 5,
                'views' => 180,
            ],
            [
                'title' => 'Kegiatan Tahfiz Al-Qur’an Semester Ganjil Berjalan Lancar',
                'category' => 'Kegiatan',
                'excerpt' => 'Program tahfiz Al-Qur’an menjadi salah satu kegiatan unggulan yang diikuti seluruh peserta didik.',
                'content' => '<p>Program tahfiz Al-Qur’an di MA NU Raden Umar Said Kudus terus berjalan dengan lancar. Setiap pekan, peserta didik menyetorkan hafalan kepada guru pembimbing.</p><p>Program ini bertujuan membentuk generasi yang dekat dengan Al-Qur’an sekaligus memperkuat karakter religius siswa.</p>',
                'tags' => ['Tahfiz'],
                'days' => 9,
                'views' => 132,
            ],
            [
                'title' => 'Workshop Literasi Digital untuk Guru dan Siswa',
                'category' => 'Berita Madrasah',
                'excerpt' => 'Madrasah menggelar workshop literasi digital untuk meningkatkan kemampuan pemanfaatan teknologi secara bijak.',
                'content' => '<p>Dalam rangka menyiapkan generasi yang melek teknologi, MA NU Raden Umar Said Kudus menggelar workshop literasi digital selama dua hari.</p><p>Materi meliputi keamanan digital, etika bermedia sosial, serta pemanfaatan aplikasi produktivitas untuk pembelajaran.</p>',
                'tags' => [],
                'days' => 14,
                'views' => 98,
            ],
            [
                'title' => 'Peringatan Hari Santri Nasional Berlangsung Khidmat',
                'category' => 'Kegiatan',
                'excerpt' => 'Seluruh civitas akademika mengikuti upacara dan rangkaian kegiatan Hari Santri Nasional.',
                'content' => '<p>MA NU Raden Umar Said Kudus memperingati Hari Santri Nasional dengan upacara bendera dan kegiatan keagamaan.</p><p>Peringatan ini menjadi momentum untuk meneguhkan semangat santri dalam menuntut ilmu dan mengabdi kepada bangsa.</p>',
                'tags' => [],
                'days' => 20,
                'views' => 76,
            ],
            [
                'title' => 'Kolaborasi Riset Siswa bersama Perguruan Tinggi Lokal',
                'category' => 'Berita Madrasah',
                'excerpt' => 'Madrasah menjalin kerja sama riset sederhana antara siswa dan perguruan tinggi lokal.',
                'content' => '<p>Untuk menumbuhkan budaya riset, MA NU Raden Umar Said Kudus menjalin kolaborasi dengan perguruan tinggi lokal.</p><p>Siswa mendapat kesempatan belajar metodologi penelitian dan mempresentasikan hasil karyanya.</p>',
                'tags' => ['Ekstrakurikuler'],
                'days' => 26,
                'views' => 64,
            ],
        ];

        foreach ($posts as $index => $data) {
            $category = $categories->firstWhere('name', $data['category']);
            $post = Post::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $category?->id,
                    'user_id' => $author->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'status' => 'published',
                    'published_at' => now()->subDays($data['days']),
                    'views' => $data['views'],
                    'meta_title' => $data['title'],
                    'meta_description' => $data['excerpt'],
                ]
            );
            $post->tags()->sync($tags->whereIn('name', $data['tags'])->pluck('id'));
        }

        $pages = [
            ['Sejarah', 'sejarah', '<p>MA NU Raden Umar Said Kudus didirikan pada tahun 1998 oleh para tokoh Nahdlatul Ulama sebagai wujud kepedulian terhadap pendidikan Islam.</p><p>Dari ruang belajar sederhana, madrasah terus berkembang hingga memiliki gedung sendiri, laboratorium, perpustakaan, dan berbagai fasilitas pendukung.</p>'],
            ['Visi & Misi', 'visi-misi', '<h2>Visi</h2><p>Menjadi madrasah aliyah unggulan yang melahirkan generasi Qur’ani, berilmu, berakhlak mulia, dan berdaya saing global.</p><h2>Misi</h2><ul><li>Menyelenggarakan pendidikan yang memadukan ilmu agama dan ilmu umum.</li><li>Membina akhlak mulia dan kepribadian tangguh.</li><li>Mengembangkan potensi akademik dan non-akademik.</li><li>Mewujudkan lingkungan belajar yang aman dan nyaman.</li><li>Membangun kemitraan dengan orang tua dan masyarakat.</li></ul>'],
            ['Struktur Organisasi', 'struktur-organisasi', '<p>Struktur organisasi MA NU Raden Umar Said Kudus terdiri dari Kepala Madrasah, Wakil Kepala Bidang Kurikulum, Kesiswaan, Sarana Prasarana, Humas, serta dewan guru dan tenaga kependidikan.</p><ul><li>Kepala Madrasah: Drs. H. Ahmad Fauzi, M.Pd.</li><li>Waka Kurikulum: Muhammad Rizqi, S.Pd.</li><li>Waka Kesiswaan: Siti Aminah, S.Pd.</li><li>Waka Sarana Prasarana: Ahmad Zaini, S.T.</li><li>Waka Humas: Nur Hidayah, S.Sos.</li></ul>'],
        ];

        foreach ($pages as [$title, $slug, $content]) {
            Page::updateOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content, 'is_published' => true]);
        }

        $announcements = [
            ['Pengumuman Libur Semester Ganjil', 'Kegiatan belajar mengajar diliburkan mulai 20 Desember 2026 hingga 3 Januari 2027.', 1, 15],
            ['Jadwal Ujian Akhir Semester', 'Ujian akhir semester ganjil dilaksanakan pada 8-15 Desember 2026. Peserta didik wajib membawa kartu ujian.', 5, 20],
            ['Pembayaran Administrasi Bulan Ini', 'Pembayaran administrasi dapat dilakukan melalui bendahara madrasah pada jam kerja.', 0, 30],
        ];

        foreach ($announcements as [$title, $content, $start, $end]) {
            Announcement::updateOrCreate(['title' => $title], [
                'content' => $content,
                'start_date' => now()->addDays($start),
                'end_date' => now()->addDays($end),
            ]);
        }

        $events = [
            ['Peringatan Maulid Nabi Muhammad SAW', 'Kegiatan keagamaan dan lomba islami dalam rangka memperingati Maulid Nabi.', 'Aula Madrasah', 7, 8],
            ['Study Tour Siswa Kelas XI', 'Kunjungan edukatif ke museum dan perguruan tinggi.', 'Semarang', 14, 16],
            ['Pekan Olahraga dan Seni Madrasah', 'Kompetisi olahraga dan seni antar kelas.', 'Lapangan Madrasah', 21, 23],
        ];

        foreach ($events as [$title, $description, $location, $start, $end]) {
            Event::updateOrCreate(['title' => $title], [
                'description' => $description,
                'location' => $location,
                'start_at' => now()->addDays($start)->setTime(8, 0),
                'end_at' => now()->addDays($end)->setTime(15, 0),
            ]);
        }

        $teachers = [
            ['Drs. H. Ahmad Fauzi, M.Pd.', '197001011998031001', 'Kepala Madrasah', 'Pendidikan Agama Islam'],
            ['Muhammad Rizqi, S.Pd.', '198502022010011002', 'Waka Kurikulum', 'Matematika'],
            ['Siti Aminah, S.Pd.', '198703032011012003', 'Waka Kesiswaan', 'Bahasa Indonesia'],
            ['Ahmad Zaini, S.T.', '198904042012011004', 'Waka Sarana Prasarana', 'Fisika'],
            ['Nur Hidayah, S.Sos.', '199005052013012005', 'Waka Humas', 'Sosiologi'],
            ['Abdul Rahman, S.Ag.', '199106062014011006', 'Guru', 'Al-Qur’an Hadis'],
            ['Dewi Lestari, S.Pd.', '199207072015012007', 'Guru', 'Biologi'],
            ['Hasan Basri, S.Kom.', '199308082016011008', 'Guru', 'Informatika'],
        ];

        foreach ($teachers as $index => [$name, $nip, $position, $subject]) {
            Teacher::updateOrCreate(['nip' => $nip], [
                'name' => $name,
                'position' => $position,
                'subject' => $subject,
                'order' => $index,
                'is_active' => true,
            ]);
        }

        $programs = [
            ['Program IPA', 'Program unggulan yang mempersiapkan siswa melanjutkan studi di bidang sains dan teknologi.'],
            ['Program IPS', 'Program yang membekali siswa dengan pemahaman sosial, ekonomi, dan humaniora.'],
            ['Program Keagamaan', 'Program khusus pendalaman ilmu agama, fikih, tafsir, dan hadis.'],
            ['Program Tahfiz', 'Program hafalan Al-Qur’an dengan bimbingan intensif dan target terukur.'],
        ];

        foreach ($programs as [$name, $description]) {
            Program::updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $extracurriculars = [
            ['Pramuka', 'Membentuk kemandirian, kedisiplinan, dan jiwa kepemimpinan.', 'Ahmad Zaini, S.T.'],
            ['Palang Merah Remaja', 'Melatih kepedulian sosial dan keterampilan pertolongan pertama.', 'Dewi Lestari, S.Pd.'],
            ['Futsal', 'Menyalurkan bakat olahraga dan semangat sportivitas.', 'Hasan Basri, S.Kom.'],
            ['Rebana', 'Mengembangkan seni musik islami dan kekompakan tim.', 'Abdul Rahman, S.Ag.'],
            ['Karya Ilmiah Remaja', 'Melatih kemampuan meneliti, menulis, dan presentasi.', 'Muhammad Rizqi, S.Pd.'],
            ['Paskibra', 'Melatih kedisiplinan dan jiwa nasionalisme.', 'Siti Aminah, S.Pd.'],
        ];

        foreach ($extracurriculars as [$name, $description, $mentor]) {
            Extracurricular::updateOrCreate(['name' => $name], ['description' => $description, 'mentor' => $mentor]);
        }

        $facilities = [
            ['Masjid', 'Pusat kegiatan ibadah dan pembinaan keagamaan siswa.'],
            ['Laboratorium Komputer', 'Dilengkapi komputer modern untuk pembelajaran informatika.'],
            ['Perpustakaan', 'Koleksi buku pelajaran, referensi, dan bacaan umum yang lengkap.'],
            ['Aula', 'Ruang serbaguna untuk kegiatan seminar, lomba, dan pertemuan.'],
            ['Lapangan Olahraga', 'Lapangan multifungsi untuk futsal, voli, dan upacara.'],
            ['Ruang Kelas Ber-AC', 'Ruang belajar nyaman dengan proyektor dan pendingin ruangan.'],
        ];

        foreach ($facilities as [$name, $description]) {
            Facility::updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $achievements = [
            ['Juara 1 Olimpiade Matematika Kabupaten', 'Kabupaten', '2026', 'Ahmad Fadlan'],
            ['Juara 2 Lomba Karya Tulis Ilmiah Provinsi', 'Provinsi', '2026', 'Nabila Putri'],
            ['Juara 1 Musabaqah Tilawatil Qur’an Kabupaten', 'Kabupaten', '2025', 'Muhammad Farhan'],
            ['Juara 3 Futsal Pelajar Kabupaten', 'Kabupaten', '2025', 'Tim Futsal Madrasah'],
            ['Juara 1 Lomba Pidato Bahasa Arab', 'Provinsi', '2025', 'Aisyah Nur'],
            ['Juara 2 Robotik Pelajar Nasional', 'Nasional', '2024', 'Tim Robotik'],
        ];

        foreach ($achievements as [$title, $level, $year, $student]) {
            Achievement::updateOrCreate(['title' => $title], [
                'level' => $level,
                'year' => $year,
                'student_name' => $student,
            ]);
        }

        $testimonials = [
            ['Rina Marlina', '2020', 'Alhamdulillah, bekal ilmu agama dan akademik yang saya terima sangat membantu saya diterima di perguruan tinggi impian.'],
            ['Fajar Nugroho', '2019', 'Guru-guru di sini sangat perhatian. Saya belajar banyak tentang disiplin dan tanggung jawab.'],
            ['Salsabila', '2021', 'Suasana madrasah yang nyaman membuat saya betah belajar dan aktif di ekstrakurikuler.'],
            ['Ahmad Syarif', '2018', 'Program tahfiz membentuk kebiasaan baik yang masih saya jaga sampai sekarang.'],
        ];

        foreach ($testimonials as [$name, $year, $message]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'graduation_year' => $year,
                'message' => $message,
            ]);
        }

        $galleries = [
            ['Kegiatan Belajar Mengajar', 'kegiatan-belajar-mengajar', 'Dokumentasi kegiatan belajar mengajar di kelas.'],
            ['Peringatan Hari Besar Islam', 'peringatan-hari-besar-islam', 'Dokumentasi peringatan hari besar Islam di madrasah.'],
            ['Ekstrakurikuler dan Olahraga', 'ekstrakurikuler-dan-olahraga', 'Dokumentasi kegiatan ekstrakurikuler dan olahraga siswa.'],
        ];

        foreach ($galleries as [$title, $slug, $description]) {
            $gallery = Gallery::updateOrCreate(['slug' => $slug], ['title' => $title, 'description' => $description]);
            $gallery->items()->delete();

            for ($i = 1; $i <= 4; $i++) {
                GalleryItem::create([
                    'gallery_id' => $gallery->id,
                    'type' => 'foto',
                    'caption' => $title.' - Foto '.$i,
                ]);
            }

            GalleryItem::create([
                'gallery_id' => $gallery->id,
                'type' => 'video',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'caption' => 'Video dokumentasi '.$title,
            ]);
        }

        $pdf = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n5 0 obj\n<< /Length 120 >>\nstream\nBT /F1 20 Tf 72 760 Td (MA NU Raden Umar Said Kudus) Tj ET\nBT /F1 12 Tf 72 730 Td (Dokumen contoh untuk keperluan demo.) Tj ET\nendstream\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";

        $downloads = [
            ['Panduan PPDB 2026/2027', 'downloads/panduan-ppdb-2026.pdf', 'PPDB'],
            ['Kalender Pendidikan 2026/2027', 'downloads/kalender-pendidikan-2026.pdf', 'Akademik'],
            ['Formulir Pendaftaran Ekstrakurikuler', 'downloads/formulir-ekskul.pdf', 'Kesiswaan'],
        ];

        Storage::disk('public')->makeDirectory('downloads');
        foreach ($downloads as [$title, $file, $category]) {
            Storage::disk('public')->put($file, $pdf);
            Download::updateOrCreate(['title' => $title], ['file' => $file, 'category' => $category, 'download_count' => rand(5, 120)]);
        }

        $partners = [
            ['Universitas Muria Kudus', 'https://umk.ac.id'],
            ['IAIN Kudus', 'https://iainkudus.ac.id'],
            ['Pemerintah Kabupaten Kudus', 'https://kuduskab.go.id'],
            ['Nahdlatul Ulama', 'https://nu.or.id'],
            ['Bank Syariah Indonesia', 'https://bsi.co.id'],
            ['Telkom Indonesia', 'https://telkom.co.id'],
        ];

        foreach ($partners as [$name, $url]) {
            Partner::updateOrCreate(['name' => $name], ['url' => $url]);
        }

        $sliders = [
            ['Selamat Datang di MA NU Raden Umar Said', 'Madrasah unggulan dengan pendidikan agama dan umum yang seimbang.', '/profil/sejarah'],
            ['PPDB 2026/2027 Telah Dibuka', 'Daftar sekarang dan raih masa depan gemilang bersama kami.', '/ppdb'],
        ];

        foreach ($sliders as $index => [$title, $subtitle, $link]) {
            Slider::updateOrCreate(['title' => $title], [
                'subtitle' => $subtitle,
                'link' => $link,
                'order' => $index,
                'is_active' => true,
            ]);
        }
    }
}
