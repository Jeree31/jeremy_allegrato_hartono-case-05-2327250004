<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $query = Booking::with(['user', 'vehicle', 'latestPayment'])->latest();

        if (in_array($status, ['pending', 'approved', 'rejected', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status'));
    }

    public function approve(Request $request, Booking $booking)
    {
        $vehicle = $booking->vehicle;
        if (!$vehicle->isAvailableBetween($booking->start_date->toDateString(), $booking->end_date->toDateString(), $booking->id)) {
            return back()->with('error', 'Tidak dapat menyetujui pemesanan karena terdapat bentrok jadwal dengan pemesanan lain.');
        }

        $booking->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note') ?: 'Pemesanan disetujui. Silakan lakukan konfirmasi pembayaran.',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pemesanan {$booking->booking_code} berhasil disetujui.");
    }

    public function reject(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pemesanan {$booking->booking_code} telah ditolak.");
    }

    public function complete(Booking $booking)
    {
        $booking->update([
            'status' => 'completed',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $booking->vehicle->update(['status' => 'tersedia']);

        return back()->with('success', "Pemesanan {$booking->booking_code} ditandai selesai dan unit tersedia kembali.");
    }
}
