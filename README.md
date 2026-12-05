# Website Company Profile & Backend Admin - Tivi Internet (Tivinet)

Website company profile penyedia layanan **internet WiFi**, dibangun dengan **Laravel 13 + Blade + Tailwind CSS v4 + MySQL (XAMPP) + DomPDF**, bergaya **Nordic Signal (modern minimalis: biru navy, putih bersih, aksen cobalt)**.

## Akun Administrator Default

Setelah menjalankan seeder (`php artisan migrate --seed`), gunakan akun berikut untuk masuk melalui `/login`:

- **URL Login:** `http://127.0.0.1:8000/login`
- **Email:** `admin@example.com`
- **Password:** `password123`

> Password disimpan ter-hash menggunakan cast `hashed` pada model `User`. Disarankan segera mengganti kredensial di lingkungan produksi.

## Fitur Utama

### Halaman Publik (Terintegrasi Database)
- **Beranda (`/`)**: hero, 5 paket unggulan aktif, keunggulan, alur pemasangan, 3 artikel terbaru terbit, serta popup pendaftaran pasang WiFi dan chat WhatsApp.
- **Tentang Kami (`/tentang`)**: profil perusahaan, visi, misi, nilai, alamat, jam layanan, dan tautan Google Maps dari tabel `company_profiles`.
- **Produk (`/produk`)**: daftar paket WiFi berstatus `aktif` dengan pagination 5 per halaman, gradasi warna per kecepatan Mbps, dan popup detail.
- **Artikel (`/artikel` & `/artikel/{slug}`)**: daftar artikel terbit (`status = publish`) dengan pencarian, pagination, halaman detail, dan artikel terkait.
- **Galeri (`/galeri`)**: galeri foto dokumentasi dengan filter kategori dan pagination.
- **Kontak (`/kontak`)**: formulir kirim pesan dan informasi kontak dinamis dari database.

### Backend & Panel Administrator (`/admin/*`)
- **Autentikasi Manual (Tanpa Package Auth)**: Login (`/login`) & Logout (`POST /logout`) memakai Laravel Session (`Auth::attempt()`, `session()->regenerate()`, `session()->invalidate()`, `session()->regenerateToken()`), dilindungi middleware `auth` + `IsAdmin`.
- **Dashboard (`/admin/dashboard`)**: kartu ringkasan jumlah Artikel, Produk, Galeri, serta pendaftaran & pesan masuk, lengkap dengan nama admin login dan pintasan cepat.
- **CRUD Profil Perusahaan (`/admin/company-profile`)**: kelola nama perusahaan, tagline, deskripsi, visi, misi, alamat, telepon, WhatsApp, email, jam layanan, sosial media, serta upload & hapus logo.
- **CRUD Artikel / Berita (`/admin/articles`)**: kelola judul, slug unik otomatis, ringkasan, isi, status (`draft`/`publish`), tanggal terbit, upload gambar sampul, pencarian, filter status, dan konfirmasi hapus.
- **CRUD Produk / Layanan (`/admin/products`)**: kelola paket WiFi, kategori, kecepatan Mbps, harga, fitur, toggle unggulan/terlaris, status (`aktif`/`nonaktif`), upload gambar, pencarian, filter, dan tombol **Cetak PDF**.
- **CRUD Galeri (`/admin/galleries`)**: kelola foto dokumentasi, kategori, keterangan, upload/ganti gambar, pencarian, dan konfirmasi hapus.
- **Laporan PDF (`/admin/reports` & `/admin/reports/products/pdf`)**: pratinjau laporan dan ekspor daftar produk ke PDF menggunakan `barryvdh/laravel-dompdf` (kop perusahaan, judul laporan, tanggal cetak, tabel bernomor urut).

## Kebutuhan Sistem

| Perangkat lunak | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru | aktifkan ekstensi `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`, `dom`, `xml`, `zip` |
| MySQL / MariaDB | XAMPP / MariaDB 10.4+ | buat database kosong bernama `tivi_internet` |
| Composer | 2.x | https://getcomposer.org |
| Node.js | 20 LTS atau lebih baru | https://nodejs.org |

## Cara Menjalankan Project

1. Salin repository atau ekstrak folder project, lalu masuk ke folder project:
   ```bash
   cd tivi-internet
   ```
2. Pasang dependensi PHP dan salin konfigurasi environment:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Nyalakan **MySQL (XAMPP)**, buat database kosong bernama `tivi_internet` (melalui phpMyAdmin atau terminal), lalu jalankan migrasi dan seeder:
   ```bash
   sudo /opt/lampp/lampp startmysql
   /opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS tivi_internet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   php artisan migrate --seed
   ```
4. Buat symbolic link untuk akses gambar upload di `storage/app/public`:
   ```bash
   php artisan storage:link
   ```
5. Pasang dependensi frontend dan build asset Vite:
   ```bash
   npm install
   npm run build
   ```
6. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
7. Buka **http://127.0.0.1:8000** untuk website publik atau **http://127.0.0.1:8000/login** untuk login admin.

## File Dump Database (`.sql`)

Untuk mengekspor ulang database MySQL ke [`database/tivi_internet.sql`](database/tivi_internet.sql):
```bash
/opt/lampp/bin/mysqldump -u root tivi_internet > database/tivi_internet.sql
```
Untuk mengimpor file `.sql` ke MySQL baru:
```bash
/opt/lampp/bin/mysql -u root tivi_internet < database/tivi_internet.sql
```
(Atau jalankan `php artisan migrate:fresh --seed` untuk membentuk ulang seluruh tabel dan data contoh.)

## Menjalankan Tes

```bash
php artisan test
```

## Struktur Penting

```text
app/Http/Controllers/
  AuthController.php
  PageController.php, ProductController.php, ArticleController.php, GalleryController.php
  ContactController.php, InstallationController.php
  Admin/ (DashboardController, CompanyProfileController, ArticleController, ProductController, GalleryController, ReportController)
app/Http/Middleware/IsAdmin.php
app/Http/Requests/ (Auth/LoginRequest + Form Request tiap modul di Admin/)
app/Models/ (User, CompanyProfile, Article, Product, Gallery, ContactMessage, InstallationRequest)
app/Support/ImageStorage.php
database/
  migrations/
  seeders/ (AdminSeeder, CompanyProfileSeeder, ProductSeeder, ArticleSeeder, GallerySeeder)
  tivi_internet.sql
resources/views/
  layouts/ (public.blade.php, app.blade.php, admin.blade.php)
  auth/login.blade.php
  admin/ (dashboard, company-profile, articles, products, galleries, reports)
  pages/ (home, about, products, contact, galleries, articles/)
routes/web.php
tests/Feature/ (WebsiteTest, AdminAuthTest, AdminCrudTest, PublicContentTest, ReportPdfTest)
```

Berbasis kerangka kerja [Laravel](https://laravel.com) (lisensi MIT).
