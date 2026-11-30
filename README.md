<<<<<<< HEAD
# DriveNusa — Aplikasi Web Penyewaan Kendaraan

Aplikasi web dinamis dan interaktif untuk **Sistem Informasi Penyewaan Kendaraan** yang dibangun menggunakan **Laravel**, **MySQL**, **Tailwind CSS**, **SweetAlert2**, dan **Chart.js**. Proyek ini dikembangkan untuk memenuhi spesifikasi proyek uji kompetensi Skema Sertifikasi **Pengembang Web (Web Developer) — LSP Universitas Multi Data Palembang (621/UMDP/XI/Q/2022)**.

---

## Daftar Isi

1. [Fitur Utama & Use Case](#fitur-utama--use-case)
2. [Spesifikasi & Dependensi](#spesifikasi--dependensi)
3. [Struktur Database (MySQL)](#struktur-database-mysql)
4. [Fitur Alert Notification & Multimedia](#fitur-alert-notification--multimedia)
5. [Panduan Instalasi](#panduan-instalasi)
6. [Akun Demo Pengujian](#akun-demo-pengujian)
7. [Pengujian Aplikasi (Testing)](#pengujian-aplikasi-testing)
8. [Manajemen Proyek & GitHub](#manajemen-proyek--github)

---

## Fitur Utama & Use Case

### Aktor 1: Penyewa
- **Pendaftaran Akun** (`/register`): Calon penyewa mendaftarkan akun beserta data identitas (Nama, Email, No. HP, NIK, Alamat). Status awal akun adalah `pending`.
- **Melihat Status Pendaftaran Akun**:
  - Melalui halaman publik **Cek Status Akun** (`/cek-status`) menggunakan email terdaftar.
  - Melalui halaman **Status Akun** (`/status-akun`) setelah login (menampilkan status `pending`, `approved`, atau `rejected` beserta alasan penolakan dari Admin).
- **Login ke Aplikasi** (`/login`): Otentikasi berbasis session Laravel.
- **Pemesanan Sewa Kendaraan** (`/penyewa/pemesanan/buat`): Memilih armada, menentukan tanggal mulai & selesai sewa, lokasi pengambilan, kalkulasi biaya otomatis per hari, serta validasi otomatis bentrok jadwal.
- **Melihat Status Pemesanan** (`/penyewa/pemesanan`): Memantau status pesanan (`Menunggu Verifikasi`, `Disetujui`, `Ditolak`, `Selesai`, `Dibatalkan`) dan riwayat pembayaran.
- **Konfirmasi Pembayaran** (`/penyewa/pemesanan/{booking}/bayar`): Mengunggah bukti transfer/pembayaran, nominal, metode pembayaran, dan tanggal transfer untuk pesanan yang telah disetujui Admin.
- **Melihat Pengumuman** (`/pengumuman`): Melihat papan pengumuman resmi (promo, informasi operasional, jadwal pemeliharaan).

### Aktor 2: Admin
- **Login & Dashboard Analitik** (`/admin/dashboard`): Ringkasan KPI penyewa, pemesanan, pembayaran, pendapatan terverifikasi, dan grafik status pemesanan interaktif (**Chart.js**).
- **Verifikasi Pendaftaran Akun** (`/admin/penyewa`): Menerima (`approved`) atau menolak (`rejected` dengan alasan wajib) akun penyewa baru.
- **Verifikasi Pemesanan Sewa Kendaraan** (`/admin/pemesanan`): Menerima, menolak (dengan catatan), atau menandai selesai transaksi penyewaan.
- **Verifikasi Pembayaran** (`/admin/pembayaran`): Memeriksa preview bukti transfer dan memverifikasi atau menolak pembayaran.
- **Kelola Pengumuman (CRUD)** (`/admin/pengumuman`): Menambah, mengubah, mengaktifkan/menonaktifkan, dan menghapus pengumuman.
- **Kelola Kendaraan (CRUD)** (`/admin/kendaraan`): Menambah, mengubah, menghapus unit armada termasuk unggah foto & video pratinjau kendaraan.
- **Pemantauan & Alert Sistem** (`/admin/system-alerts`): Memeriksa kesehatan sistem secara real-time, memicu simulasi alert gangguan, dan menandai alert selesai (*resolved*).

---

## Spesifikasi & Dependensi

| Komponen | Teknologi / Versi |
| :--- | :--- |
| **Bahasa & Runtime** | PHP `^8.3` (diuji pada PHP 8.4) |
| **Framework Backend** | Laravel Framework `^13.x` |
| **Database** | MySQL / MariaDB (`rental_kendaraan`) |
| **Framework CSS** | Tailwind CSS `^4.0` (`@tailwindcss/vite`) |
| **Build Tool** | Vite `^8.0` & `laravel-vite-plugin` |
| **Library Eksternal JS** | `sweetalert2` (notifikasi & dialog interaktif), `chart.js` (grafik dashboard) |
| **Pengujian Otomatis** | PHPUnit `^12.5` (Feature Tests) |

---

## Struktur Database (MySQL)

Aplikasi menggunakan **6 tabel relasional** (melebihi batas minimal 3 tabel):

1. `users` — Data akun Admin dan Penyewa (`role`, `account_status`, `nik`, `phone`, `address`, `rejection_reason`, `verified_by`, `verified_at`).
2. `vehicles` — Data armada kendaraan (`name`, `brand`, `type`, `plate_number`, `year`, `transmission`, `fuel_type`, `capacity`, `price_per_day`, `status`, `image_path`, `video_path`).
3. `bookings` — Data transaksi pemesanan sewa (`booking_code`, `user_id`, `vehicle_id`, `start_date`, `end_date`, `total_days`, `total_price`, `pickup_location`, `status`, `admin_note`, `verified_by`).
4. `payments` — Data konfirmasi pembayaran (`booking_id`, `user_id`, `amount`, `payment_method`, `sender_name`, `proof_image_path`, `payment_date`, `status`, `admin_note`, `verified_by`).
5. `announcements` — Data pengumuman (`title`, `category`, `content`, `image_path`, `is_active`, `published_at`, `created_by`).
6. `system_alerts` — Log & status peringatan sistem (`level`, `title`, `message`, `source`, `is_resolved`, `resolved_at`, `resolved_by`).

```mermaid
erDiagram
    users ||--o{ bookings : membuat
    vehicles ||--o{ bookings : disewa_dalam
    bookings ||--o{ payments : memiliki
    users ||--o{ payments : mengirim
    users ||--o{ announcements : menerbitkan
    users ||--o{ system_alerts : menyelesaikan
```

---

## Fitur Alert Notification & Multimedia

1. **Alert Saat Aplikasi Bermasalah**:
   - `App\Services\SystemHealthService` memeriksa koneksi database MySQL, izin tulis direktori `storage/`, kesiapan aset upload, serta alert aktif pada tabel `system_alerts` maupun file fallback `storage/logs/system_alert.json`.
   - Global Exception Handler pada `bootstrap/app.php` otomatis mencatat error aplikasi sebagai alert kritis.
   - Jika terdeteksi gangguan atau alert aktif, banner merah **[ALERT]** langsung muncul di bagian atas seluruh halaman aplikasi. Admin dapat menguji maupun menyelesaikan alert melalui menu **Alert Sistem** (`/admin/system-alerts`).
2. **Unsur Multimedia (Gambar & Video)**:
   - Setiap kendaraan memiliki foto unit berkualitas tinggi di `public/media/vehicles/` serta pemutar video HTML5 (`<video controls>`) dengan file video MP4 lokal di `public/media/videos/showcase.mp4`.
   - Admin juga dapat mengunggah foto dan video baru secara dinamis melalui form CRUD Kendaraan.

---

## Panduan Instalasi

### Prasyarat
- PHP >= 8.3 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`)
- Composer
- Node.js & NPM
- MySQL / MariaDB (misal melalui XAMPP atau Laragon)

### Langkah Instalasi

1. **Masuk ke direktori proyek** (atau clone dari GitHub):
   ```bash
   git clone <url-repository-github-anda> rental-kendaraan
   cd rental-kendaraan
   ```

2. **Instal dependensi PHP & JavaScript**:
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment (`.env`)**:
   Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan koneksi MySQL:
   ```env
=======
# DriveNusa: Case 05 Sistem Informasi Penyewaan Kendaraan

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8  
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Jeremy Allegrato Hartono |
| NPM | 2327250004 |
| Case | 05: Sistem Informasi Penyewaan Kendaraan |

## Deskripsi Aplikasi

**DriveNusa** adalah aplikasi web penyewaan kendaraan yang dibangun menggunakan Laravel. Aplikasi ini membantu pelanggan melihat informasi kendaraan, mendaftar akun, mengajukan penyewaan, memantau status transaksi, mengirim konfirmasi pembayaran, dan membaca pengumuman.

Aplikasi memiliki dua aktor utama:

- **Pelanggan (penyewa):** mendaftar, masuk ke sistem, melihat katalog kendaraan, mengajukan penyewaan, memantau status pemesanan, dan mengunggah bukti pembayaran.
- **Admin:** memverifikasi pendaftaran pelanggan, mengelola kendaraan, memverifikasi pemesanan dan pembayaran, mengelola pengumuman, serta memantau dashboard dan peringatan sistem.

## Fitur Utama

Checklist `[x]` menunjukkan fitur yang telah dikonfirmasi melalui tampilan atau pengujian pengguna. Checklist `[ ]` menunjukkan fitur yang tersedia dalam struktur aplikasi tetapi belum selesai diverifikasi secara langsung.

**Pelanggan**
- [x] Pendaftaran akun dan melihat status pendaftaran (halaman status telah diperiksa)
- [x] Login pelanggan dan logout (alur lengkap belum diverifikasi)
- [x] Melihat katalog/detail kendaraan dan mengajukan penyewaan
- [x] Melihat status dan riwayat transaksi penyewaan
- [x] Konfirmasi pembayaran dengan bukti pembayaran
- [x] Melihat pengumuman

**Admin**
- [x] Login dan dashboard administrator
- [x] Verifikasi pendaftaran akun (terima/tolak; berdasarkan pengujian pengguna)
- [x] Verifikasi transaksi penyewaan (terima/tolak)
- [x] Verifikasi pembayaran (terima/tolak)
- [x] Kelola pengumuman (tambah, ubah, hapus)

**Fitur tambahan**
- [x] Kelola kendaraan: tambah, edit, hapus, dan ubah status (berdasarkan pengujian pengguna)
- [x] Dashboard statistik dan grafik ditampilkan
- [ ] Pemantauan dan penyelesaian peringatan sistem (*system alerts*)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.4.28 (lingkungan pengembangan) |
| Laravel | 13.44.1 (terpasang saat pemeriksaan) |
| Database | MariaDB 10.11.19 melalui XAMPP; koneksi Laravel menggunakan driver `mysql` |
| Database lokal | `rental_kendaraan` |
| Framework CSS | Tailwind CSS 4 |
| Build tool | Vite 8 dan Laravel Vite Plugin 3.1 |
| Node.js | 26.13.1 (lingkungan pengembangan) |
| NPM | 11.20.0 (lingkungan pengembangan) |
| Library tambahan | Chart.js 4.6.2, SweetAlert2 11.26.26, Laravel Tinker, FakerPHP, Laravel Pint, PHPUnit |

Versi package pada `composer.json` dan `package.json` menggunakan rentang versi; versi lingkungan di atas berasal dari hasil pemeriksaan terminal.

## Struktur Database

Aplikasi memiliki **6 tabel utama** dan sejumlah tabel pendukung Laravel. Seluruh **9 migration** berstatus `Ran` saat diperiksa.

| Tabel | Fungsi utama |
|---|---|
| `users` | Akun admin/penyewa, informasi kontak, peran, status pendaftaran, dan verifikasi |
| `vehicles` | Identitas kendaraan, tipe, plat nomor, kapasitas, harga per hari, media, dan status |
| `bookings` | Kode pemesanan, penyewa, kendaraan, tanggal sewa, durasi, biaya, dan status verifikasi |
| `payments` | Pembayaran pemesanan, metode, pengirim, bukti transfer, dan status verifikasi |
| `announcements` | Pengumuman, kategori, konten, publikasi, dan pembuat |
| `system_alerts` | Peringatan sistem, tingkat urgensi, sumber, dan status penyelesaian |

**Relasi utama:**

- `bookings.user_id` → `users.id` dan `bookings.vehicle_id` → `vehicles.id`.
- `payments.booking_id` → `bookings.id` dan `payments.user_id` → `users.id`.
- `announcements.created_by` → `users.id` (boleh kosong).
- `system_alerts.resolved_by` → `users.id` (boleh kosong).
- Kolom `verified_by` pada `users`, `bookings`, dan `payments` merujuk ke `users.id` untuk mencatat admin verifikator (boleh kosong).

Tabel pendukung Laravel: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.

## Instalasi

**Prasyarat:** PHP 8.3 atau lebih baru, Composer, Node.js dan NPM, serta MariaDB/MySQL yang berjalan. Aktifkan ekstensi PHP yang dibutuhkan Laravel.

1. Clone repository dan masuk ke folder proyek:

   ```bash
   git clone https://github.com/Jeree31/jeremy_allegrato_hartono-case-05-2327250004.git
   cd jeremy_allegrato_hartono-case-05-2327250004
   ```

2. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

3. Buat file environment dan application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Untuk PowerShell Windows, gunakan `Copy-Item .env.example .env` jika perintah `cp` tidak tersedia.

4. Buat database kosong bernama `rental_kendaraan`, lalu atur bagian berikut di `.env` sesuai konfigurasi lokal:

   ```dotenv
>>>>>>> origin/main
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rental_kendaraan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

<<<<<<< HEAD
4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Buat Database MySQL**:
   Nyalakan layanan MySQL (misal lewat XAMPP Control Panel), lalu buat database bernama `rental_kendaraan`:
   ```sql
   CREATE DATABASE rental_kendaraan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Jalankan Migrasi & Seeder Database**:
=======
   Contoh `root` tanpa password hanya cocok untuk konfigurasi XAMPP lokal tertentu. Gunakan kredensial database yang benar pada komputer masing-masing. **Jangan unggah file `.env` ke GitHub.**

5. Jalankan migration dan seeder untuk menyiapkan data demo:

>>>>>>> origin/main
   ```bash
   php artisan migrate --seed
   ```

<<<<<<< HEAD
7. **Buat Symlink Storage untuk Upload Gambar & Video**:
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Server Aplikasi**:
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Demo Pengujian

Data awal berikut otomatis dibuat oleh `DatabaseSeeder`:

| Peran | Email | Password | Status Akun |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@drivenusa.test` | `password` | `approved` |
| **Penyewa (Aktif)** | `budi@drivenusa.test` | `password` | `approved` |
| **Penyewa (Pending)** | `siti.pending@drivenusa.test` | `password` | `pending` |
| **Penyewa (Ditolak)** | `andi.ditolak@drivenusa.test` | `password` | `rejected` |

---

## Pengujian Aplikasi (Testing)

Aplikasi dilengkapi pengujian otomatis berbasis **PHPUnit** pada `tests/Feature/RentalWorkflowTest.php` yang menguji alur pendaftaran penyewa, otorisasi role, pemesanan sewa kendaraan, pencegahan jadwal bentrok, konfirmasi & verifikasi pembayaran, CRUD pengumuman, serta alert notification.

Jalankan perintah berikut untuk mengeksekusi seluruh pengujian:
```bash
php artisan test
```

---

## Manajemen Proyek & GitHub

Untuk menghubungkan proyek lokal ini ke repositori GitHub Anda:
```bash
git init
git add .
git commit -m "Initial commit: Aplikasi Penyewaan Kendaraan DriveNusa (Laravel + MySQL)"
git branch -M main
git remote add origin https://github.com/<username>/<nama-repo>.git
git push -u origin main
```
=======
6. Jalankan aplikasi (gunakan dua terminal):

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

   Buka `http://127.0.0.1:8000` di browser. Untuk build aset produksi, gunakan `npm run build`.

## Akun Demo

Akun berikut dibuat oleh `DatabaseSeeder.php` dan telah ditemukan pada database pengembangan setelah proses seeding.

| Role / Status | Email | Password |
|---|---|---|
| Admin | `admin@drivenusa.test` | `password` |
| Pelanggan (Disetujui) | `budi@drivenusa.test` | `password` |
| Pelanggan (Menunggu Verifikasi) | `siti.pending@drivenusa.test` | `password` |
| Pelanggan (Ditolak) | `andi.ditolak@drivenusa.test` | `password` |

**Catatan:** Status akun demo dapat berubah setelah pengujian admin. Jalankan seeder kembali untuk mengembalikan status yang ditetapkan dalam `DatabaseSeeder.php`. Akun dan password di atas hanya untuk demonstrasi lokal, bukan penggunaan produksi.

## Dependensi

| Package / Tool | Fungsi |
|---|---|
| `laravel/framework` | Framework backend, routing, ORM, validasi, dan autentikasi aplikasi |
| `laravel/tinker` | Menjalankan perintah interaktif untuk memeriksa model dan database |
| `tailwindcss` dan `@tailwindcss/vite` | Styling antarmuka dan integrasi CSS dengan Vite |
| `vite` dan `laravel-vite-plugin` | Pengembangan dan build aset CSS/JavaScript |
| `chart.js` | Visualisasi grafik pada antarmuka |
| `sweetalert2` | Dialog dan notifikasi interaktif |
| `concurrently` | Menjalankan beberapa proses development secara bersamaan |
| `fakerphp/faker` | Pembuatan data contoh untuk pengujian (development) |
| `laravel/pint` | Pemformatan kode PHP (development) |
| `phpunit/phpunit` | Pengujian otomatis (development) |
| `mockery/mockery` | Mocking dependensi dalam pengujian (development) |
| `laravel/pail`, `laravel/pao`, `nunomaduro/collision` | Utilitas development, logging, dan keluaran error |

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| Google Antigravity | Membantu proses pembuatan dan pengembangan website DriveNusa, termasuk penyusunan kode dan implementasi fitur aplikasi | [Tidak ada Link] |
| ChatGPT | Pendampingan debugging Laravel, pemeriksaan database dan Git, pengujian alur aplikasi, serta penyusunan dokumentasi README | [https://chatgpt.com/share/6b0d1288-4e48-83ec-a3a2-9c9ebd8a5068] |


## Screenshot

**Halaman utama**  
>>>>>>> origin/main
