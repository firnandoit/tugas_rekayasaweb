# MA NU Raden Umar Said — Portal Sekolah

Portal resmi MA NU Raden Umar Said (Kudus) berbasis Laravel + Blade + Tailwind CSS.
Berisi situs publik, PPDB online, panel admin, pengaturan situs, serta manajemen
pengguna dan hak akses.

## Fitur

- **Situs publik**: beranda, profil madrasah, berita, guru & staf, program,
  ekstrakurikuler, fasilitas, prestasi, galeri dengan lightbox, unduhan,
  pengumuman, agenda, kontak + peta, dan tombol WhatsApp.
- **PPDB online**: formulir pendaftaran, cek status pendaftaran, dan ekspor CSV
  pendaftar dari panel admin.
- **Panel admin**: dashboard statistik, grafik pendaftar bulanan, CRUD berbasis
  modal + AJAX, pencarian, paginasi, dan log aktivitas.
- **Hak akses**: role & permission (Super Admin, Admin, Operator Berita,
  Operator PPDB, Guru). Menu sidebar otomatis mengikuti permission pengguna.
- **Pengaturan situs**: hampir semua teks, logo, favicon, dan gambar dapat
  diubah dari menu **Pengaturan Situs** tanpa mengubah kode.
- **SEO**: meta title/description, Open Graph, `sitemap.xml`, dan URL ramah
  mesin pencari (slug).
- **Navigasi admin SPA-like**: klik menu sidebar hanya memuat ulang area konten
  via AJAX; sidebar, topbar, dan status login tidak ikut dimuat ulang.

## Persyaratan

- PHP 8.3+
- Composer 2
- Node.js 20+ dan npm
- MySQL 8 (atau MariaDB 10.6+)
- Ekstensi PHP: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`

## Instalasi

1. Pasang dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

2. Salin berkas environment dan buat application key.

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL, misalnya `db_marusrus`, lalu sesuaikan `.env`:

   ```dotenv
   APP_NAME="MA NU Raden Umar Said"
   APP_URL=http://marus.test
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id
   APP_FAKER_LOCALE=id_ID

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_marusrus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan migrasi beserta data contoh.

   ```bash
   php artisan migrate:fresh --seed
   ```

5. Buat tautan penyimpanan publik (wajib untuk logo, gambar, dan berkas unduhan).

   ```bash
   php artisan storage:link
   ```

6. Build aset frontend.

   ```bash
   npm run build
   ```

7. Jalankan aplikasi.

   ```bash
   php artisan serve
   ```

   Atau arahkan virtual host (misalnya Laragon) ke folder `public`.

## Akun Demo

Semua akun hasil seeder memakai kata sandi **`password123`**.

| Email                        | Role            | Akses utama                              |
| ---------------------------- | --------------- | ---------------------------------------- |
| `admin@marusrus.sch.id`      | Super Admin     | Seluruh fitur dan pengaturan             |
| `admin2@marusrus.sch.id`     | Admin           | Konten, profil, PPDB, pesan, log         |
| `berita@marusrus.sch.id`     | Operator Berita | Berita, kategori, pengumuman, agenda     |
| `ppdb@marusrus.sch.id`       | Operator PPDB   | Periode PPDB dan data pendaftar          |
| `guru@marusrus.sch.id`       | Guru            | Dashboard dan data profil terbatas       |

> **Penting:** akun demo hanya untuk pengembangan. Ganti kata sandi atau hapus
> akun tersebut sebelum situs dipakai di lingkungan produksi.

## Struktur Panel Admin

- `/admin` — dashboard
- `/admin/posts`, `/admin/categories`, `/admin/pages`, `/admin/sliders`,
  `/admin/menus` — konten
- `/admin/announcements`, `/admin/events` — pengumuman dan agenda
- `/admin/teachers`, `/admin/programs`, `/admin/extracurriculars`,
  `/admin/facilities`, `/admin/achievements`, `/admin/testimonials`,
  `/admin/galleries`, `/admin/downloads`, `/admin/partners` — profil madrasah
- `/admin/ppdb-periods`, `/admin/ppdb-registrations` — PPDB
- `/admin/messages` — pesan kontak
- `/admin/settings` — pengaturan situs
- `/admin/users`, `/admin/roles`, `/admin/activity` — sistem

Registrasi publik dinonaktifkan. Pengguna baru hanya dapat dibuat oleh admin
melalui menu **Pengguna**.

## Pengujian

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`), sehingga tidak
mengubah database pengembangan.

```bash
php artisan test
```

Untuk memeriksa seluruh route:

```bash
php artisan route:list
```

## Catatan Pengembangan

- Semua unggahan gambar melewati `App\Support\ImageUploader` (maksimal lebar
  1600 px, kualitas 80, format jpg/jpeg/png/webp, ukuran maksimal 2 MB).
- Teks dan gambar situs diakses melalui helper `setting()` dan `setting_image()`
  dengan cache; cache dibersihkan otomatis saat pengaturan disimpan.
- Navigasi admin memakai `fetch` + `history.pushState`. Bila respons gagal
  (misalnya sesi berakhir atau server error), halaman kembali dimuat penuh
  sebagai fallback.
- Jika tampilan tidak berubah setelah mengubah CSS/JS, jalankan
  `npm run build` lalu `php artisan view:clear`.
