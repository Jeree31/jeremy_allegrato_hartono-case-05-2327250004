<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $query = Payment::with(['booking.vehicle', 'user'])->latest();

        if (in_array($status, ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'verified',
            'admin_note' => $request->input('admin_note') ?: 'Pembayaran telah diterima dan terverifikasi.',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pembayaran untuk kode {$payment->booking->booking_code} berhasil diverifikasi.");
    }

    public function reject(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pembayaran untuk kode {$payment->booking->booking_code} ditolak.");
    }
}
