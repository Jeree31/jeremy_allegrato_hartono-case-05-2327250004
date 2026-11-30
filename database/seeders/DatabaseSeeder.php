<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\SystemAlert;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@drivenusa.test'],
            [
                'name' => 'Administrator DriveNusa',
                'phone' => '081270001000',
                'nik' => '1671010101900001',
                'address' => 'Jl. Rajawali No. 14, Palembang',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'account_status' => User::STATUS_APPROVED,
                'verified_at' => now(),
            ]
        );

        $penyewaApproved = User::updateOrCreate(
            ['email' => 'budi@drivenusa.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081366778899',
                'nik' => '1671021508980002',
                'address' => 'Jl. Sudirman No. 88, Palembang',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PENYEWA,
                'account_status' => User::STATUS_APPROVED,
                'verified_by' => $admin->id,
                'verified_at' => now()->subDays(3),
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti.pending@drivenusa.test'],
            [
                'name' => 'Siti Rahma',
                'phone' => '085211223344',
                'nik' => '1671032005010004',
                'address' => 'Jl. Veteran No. 21, Palembang',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PENYEWA,
                'account_status' => User::STATUS_PENDING,
            ]
        );

        User::updateOrCreate(
            ['email' => 'andi.ditolak@drivenusa.test'],
            [
                'name' => 'Andi Wijaya',
                'phone' => '087899001122',
                'nik' => '1671041010950007',
                'address' => 'Jl. Basuki Rahmat No. 5, Palembang',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PENYEWA,
                'account_status' => User::STATUS_REJECTED,
                'rejection_reason' => 'Nomor NIK tidak sesuai dengan data registrasi. Silakan daftar ulang atau hubungi admin.',
                'verified_by' => $admin->id,
                'verified_at' => now()->subDay(),
            ]
        );

        $vehicles = [
            [
                'name' => 'Toyota Avanza Veloz 1.5 Q',
                'brand' => 'Toyota',
                'type' => 'mobil',
                'plate_number' => 'BG 1420 AB',
                'year' => 2024,
                'transmission' => 'Automatic',
                'fuel_type' => 'Bensin',
                'capacity' => 7,
                'price_per_day' => 400000,
                'status' => 'tersedia',
                'description' => 'MPV keluarga yang nyaman dan irit bahan bakar, dilengkapi AC double blower, kamera mundur, dan Apple CarPlay / Android Auto.',
                'image_path' => 'media/vehicles/avanza.jpg',
                'video_path' => 'media/videos/showcase.mp4',
            ],
            [
                'name' => 'Toyota Fortuner VRZ 4x2',
                'brand' => 'Toyota',
                'type' => 'suv',
                'plate_number' => 'BG 1888 XY',
                'year' => 2024,
                'transmission' => 'Automatic',
                'fuel_type' => 'Diesel',
                'capacity' => 7,
                'price_per_day' => 950000,
                'status' => 'tersedia',
                'description' => 'SUV tangguh berkelas premium untuk perjalanan bisnis maupun luar kota dengan suspensi empuk dan kabin luas.',
                'image_path' => 'media/vehicles/fortuner.jpg',
                'video_path' => 'media/videos/showcase.mp4',
            ],
            [
                'name' => 'Toyota Hiace Premio',
                'brand' => 'Toyota',
                'type' => 'minibus',
                'plate_number' => 'BG 7021 CD',
                'year' => 2023,
                'transmission' => 'Manual',
                'fuel_type' => 'Diesel',
                'capacity' => 14,
                'price_per_day' => 1350000,
                'status' => 'tersedia',
                'description' => 'Minibus berkapasitas besar untuk rombongan wisata keluarga, kunjungan kerja, dan perjalanan antar kota.',
                'image_path' => 'media/vehicles/hiace.jpg',
                'video_path' => 'media/videos/showcase.mp4',
            ],
            [
                'name' => 'Yamaha NMAX 155 Connected',
                'brand' => 'Yamaha',
                'type' => 'motor',
                'plate_number' => 'BG 4512 EF',
                'year' => 2024,
                'transmission' => 'Automatic',
                'fuel_type' => 'Bensin',
                'capacity' => 2,
                'price_per_day' => 125000,
                'status' => 'tersedia',
                'description' => 'Skutik maxi ergonomis untuk mobilitas perkotaan yang lincah, bagasi luas, dilengkapi 2 helm SNI dan jas hujan.',
                'image_path' => 'media/vehicles/nmax.jpg',
                'video_path' => 'media/videos/showcase.mp4',
            ],
        ];

        $vehicleModels = [];
        foreach ($vehicles as $data) {
            $vehicleModels[] = Vehicle::updateOrCreate(
                ['plate_number' => $data['plate_number']],
                $data
            );
        }

        $bookingApproved = Booking::updateOrCreate(
            ['booking_code' => 'RNT-20261125-001'],
            [
                'user_id' => $penyewaApproved->id,
                'vehicle_id' => $vehicleModels[0]->id,
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(4)->toDateString(),
                'total_days' => 3,
                'total_price' => 1200000,
                'pickup_location' => 'Kantor Pusat DriveNusa - Jl. Rajawali Palembang',
                'notes' => 'Perjalanan dinas dalam kota.',
                'status' => 'approved',
                'admin_note' => 'Pemesanan disetujui. Silakan lakukan pembayaran sebelum tanggal pengambilan.',
                'verified_by' => $admin->id,
                'verified_at' => now()->subDay(),
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'RNT-20261128-002'],
            [
                'user_id' => $penyewaApproved->id,
                'vehicle_id' => $vehicleModels[1]->id,
                'start_date' => now()->addDays(7)->toDateString(),
                'end_date' => now()->addDays(8)->toDateString(),
                'total_days' => 2,
                'total_price' => 1900000,
                'pickup_location' => 'Bandara Sultan Mahmud Badaruddin II',
                'notes' => 'Mohon unit sudah dicuci bersih.',
                'status' => 'pending',
            ]
        );

        Payment::updateOrCreate(
            ['booking_id' => $bookingApproved->id, 'user_id' => $penyewaApproved->id],
            [
                'amount' => 1200000,
                'payment_method' => 'Transfer BCA',
                'sender_name' => 'Budi Santoso',
                'proof_image_path' => 'media/vehicles/avanza.jpg',
                'payment_date' => now()->toDateString(),
                'notes' => 'Transfer lunas via m-Banking BCA.',
                'status' => 'pending',
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Promo Akhir Tahun Diskon Sewa Mingguan 15%'],
            [
                'category' => 'promo',
                'content' => "Nikmati potongan harga 15% untuk penyewaan kendaraan durasi minimal 5 hari selama periode November - Desember 2026.\n\nPromo berlaku untuk seluruh unit Mobil MPV dan SUV dengan verifikasi akun aktif.",
                'is_active' => true,
                'published_at' => now()->subDays(2),
                'created_by' => $admin->id,
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Ketentuan Verifikasi Akun & Dokumen Penyewa'],
            [
                'category' => 'info',
                'content' => "Setiap calon penyewa wajib mendaftarkan akun menggunakan NIK dan nomor WhatsApp aktif.\n\nAdmin akan memverifikasi pendaftaran akun maksimal dalam 1x24 jam sebelum Anda dapat melakukan pemesanan sewa kendaraan.",
                'is_active' => true,
                'published_at' => now()->subDays(5),
                'created_by' => $admin->id,
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Jadwal Pemeliharaan Berkala Armada Minggu Ini'],
            [
                'category' => 'pemeliharaan',
                'content' => 'Pengecekan rutin servis berkala dilakukan setiap hari Rabu pukul 08.00 - 11.00 WIB. Pastikan memesan unit minimal H-1 agar ketersediaan unit terjamin.',
                'is_active' => true,
                'published_at' => now()->subHours(12),
                'created_by' => $admin->id,
            ]
        );

        SystemAlert::updateOrCreate(
            ['title' => 'Inisialisasi Sistem Monitoring DriveNusa'],
            [
                'level' => 'info',
                'message' => 'Sistem pemantauan kesehatan aplikasi dan alert notification aktif berjalan normal.',
                'source' => 'health_check',
                'is_resolved' => true,
                'resolved_at' => now(),
                'resolved_by' => $admin->id,
            ]
        );
    }
}
