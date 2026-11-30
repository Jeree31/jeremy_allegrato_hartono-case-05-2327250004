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
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rental_kendaraan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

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
   ```bash
   php artisan migrate --seed
   ```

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
