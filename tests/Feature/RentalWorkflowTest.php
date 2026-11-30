<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\SystemAlert;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('DriveNusa')->assertSee('Toyota Avanza');
        $this->get('/pengumuman')->assertOk()->assertSee('Promo Akhir Tahun');
        $this->get('/cek-status')->assertOk();
    }

    public function test_penyewa_registration_and_verification_flow(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::STATUS_APPROVED,
        ]);

        // Penyewa registers
        $response = $this->post('/register', [
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'phone' => '081234567890',
            'nik' => '1671012345678901',
            'address' => 'Jl. Merdeka Palembang',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('account.status'));
        $user = User::where('email', 'rina@example.com')->firstOrFail();
        $this->assertEquals(User::STATUS_PENDING, $user->account_status);

        // Pending penyewa cannot access booking dashboard
        $this->actingAs($user)
            ->get(route('penyewa.dashboard'))
            ->assertRedirect(route('account.status'));

        // Public email check shows pending
        $this->get('/cek-status?email=rina@example.com')
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('Menunggu Verifikasi');

        // Admin approves penyewa
        $this->actingAs($admin)
            ->patch(route('admin.users.approve', $user))
            ->assertRedirect();

        $this->assertEquals(User::STATUS_APPROVED, $user->fresh()->account_status);

        // Approved penyewa can access dashboard
        $this->actingAs($user->fresh())
            ->get(route('penyewa.dashboard'))
            ->assertOk();
    }

    public function test_role_authorization_is_enforced(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::STATUS_APPROVED,
        ]);
        $penyewa = User::factory()->create([
            'role' => User::ROLE_PENYEWA,
            'account_status' => User::STATUS_APPROVED,
        ]);

        $this->actingAs($penyewa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('penyewa.dashboard'))->assertForbidden();
    }

    public function test_booking_and_payment_end_to_end_workflow(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::STATUS_APPROVED,
        ]);
        $penyewa = User::factory()->create([
            'role' => User::ROLE_PENYEWA,
            'account_status' => User::STATUS_APPROVED,
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Honda Brio RS',
            'brand' => 'Honda',
            'type' => 'mobil',
            'plate_number' => 'BG 9999 ZZ',
            'year' => 2024,
            'transmission' => 'Automatic',
            'fuel_type' => 'Bensin',
            'capacity' => 5,
            'price_per_day' => 300000,
            'status' => 'tersedia',
        ]);

        $start = now()->addDays(1)->toDateString();
        $end = now()->addDays(3)->toDateString(); // 3 days = 900,000

        // Penyewa creates booking
        $this->actingAs($penyewa)
            ->post(route('penyewa.bookings.store'), [
                'vehicle_id' => $vehicle->id,
                'start_date' => $start,
                'end_date' => $end,
                'pickup_location' => 'Kantor Pusat',
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertEquals(3, $booking->total_days);
        $this->assertEquals(900000, (float) $booking->total_price);
        $this->assertEquals('pending', $booking->status);

        // Overlapping booking on same vehicle is rejected
        $this->actingAs($penyewa)
            ->post(route('penyewa.bookings.store'), [
                'vehicle_id' => $vehicle->id,
                'start_date' => $start,
                'end_date' => $end,
                'pickup_location' => 'Kantor Pusat',
            ])
            ->assertSessionHasErrors('vehicle_id');

        // Admin approves booking
        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking))
            ->assertRedirect();
        $this->assertEquals('approved', $booking->fresh()->status);

        $validPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        // Penyewa confirms payment
        $this->actingAs($penyewa)
            ->post(route('penyewa.payments.store', $booking), [
                'amount' => 900000,
                'payment_method' => 'Transfer BCA',
                'sender_name' => $penyewa->name,
                'payment_date' => now()->toDateString(),
                'proof_image' => UploadedFile::fake()->createWithContent('bukti.png', $validPng),
            ])
            ->assertRedirect(route('penyewa.bookings.show', $booking));

        $payment = Payment::firstOrFail();
        $this->assertEquals('pending', $payment->status);

        // Admin verifies payment
        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $payment))
            ->assertRedirect();
        $this->assertEquals('verified', $payment->fresh()->status);
    }

    public function test_admin_can_manage_announcements_and_system_alerts(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::STATUS_APPROVED,
        ]);

        // Create announcement
        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Uji Coba',
            'category' => 'info',
            'content' => 'Konten pengumuman baru.',
            'is_active' => 1,
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::where('title', 'Pengumuman Uji Coba')->firstOrFail();

        // Update announcement
        $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Diperbarui',
            'category' => 'promo',
            'content' => 'Konten diperbarui.',
            'is_active' => 1,
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Diperbarui', 'category' => 'promo']);

        // Delete announcement
        $this->actingAs($admin)->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        // Trigger alert and verify it appears in global banner
        $this->actingAs($admin)->post(route('admin.alerts.test'), [
            'level' => 'critical',
            'title' => 'Simulasi Gangguan Server',
            'message' => 'Koneksi gateway mengalami timeout.',
        ])->assertRedirect();

        $this->get('/')->assertSee('Simulasi Gangguan Server');

        // Resolve alert
        $alert = SystemAlert::where('title', 'Simulasi Gangguan Server')->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.alerts.resolve', $alert))->assertRedirect();
        $this->assertTrue($alert->fresh()->is_resolved);
    }
}
