<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('penyewa.bookings.show', $booking)
                ->with('warning', 'Konfirmasi pembayaran hanya dapat dilakukan setelah pemesanan disetujui oleh Admin.');
        }

        $booking->load(['vehicle', 'payments']);

        return view('penyewa.payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'approved') {
            return back()->with('error', 'Pemesanan belum disetujui oleh Admin.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'payment_method' => ['required', 'string', 'max:50'],
            'sender_name' => ['required', 'string', 'max:120'],
            'payment_date' => ['required', 'date'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'sender_name' => $validated['sender_name'],
            'proof_image_path' => 'storage/' . $path,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('penyewa.bookings.show', $booking)
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim dan sedang menunggu verifikasi Admin.');
    }
}
