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
- [ ] Login pelanggan dan logout (alur lengkap belum diverifikasi)
- [ ] Melihat katalog/detail kendaraan dan mengajukan penyewaan
- [ ] Melihat status dan riwayat transaksi penyewaan
- [ ] Konfirmasi pembayaran dengan bukti pembayaran
- [ ] Melihat pengumuman

**Admin**
- [x] Login dan dashboard administrator
- [x] Verifikasi pendaftaran akun (terima/tolak; berdasarkan pengujian pengguna)
- [ ] Verifikasi transaksi penyewaan (terima/tolak)
- [ ] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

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
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rental_kendaraan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Contoh `root` tanpa password hanya cocok untuk konfigurasi XAMPP lokal tertentu. Gunakan kredensial database yang benar pada komputer masing-masing. **Jangan unggah file `.env` ke GitHub.**

5. Jalankan migration dan seeder untuk menyiapkan data demo:

   ```bash
   php artisan migrate --seed
   ```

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
| Google Antigravity | Membantu proses pembuatan dan pengembangan website DriveNusa, termasuk penyusunan kode dan implementasi fitur aplikasi | [Tambahkan tautan atau referensi sesi Antigravity jika tersedia] |
| ChatGPT | Pendampingan debugging Laravel, pemeriksaan database dan Git, pengujian alur aplikasi, serta penyusunan dokumentasi README | [Tambahkan tautan Share percakapan ChatGPT] |


## Screenshot

Tambahkan screenshot hasil aplikasi ke repository, misalnya di folder `docs/screenshots/`, lalu ganti contoh path berikut dengan nama file yang benar.

**Halaman utama**  
`![Halaman Utama DriveNusa](docs/screenshots/halaman-utama.png)`

**Dashboard Admin**  
`![Dashboard Admin](docs/screenshots/dashboard-admin.png)`

**Verifikasi akun penyewa**  
`![Verifikasi Akun](docs/screenshots/verifikasi-penyewa.png)`

**Manajemen kendaraan**  
`![Manajemen Kendaraan](docs/screenshots/manajemen-kendaraan.png)`

**Pemesanan dan pembayaran**  
`![Pemesanan dan Pembayaran](docs/screenshots/pemesanan-pembayaran.png)`

> Screenshot belum disertakan dalam README ini. Tambahkan gambar asli aplikasi sebelum pengumpulan akhir.
