<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['vehicle', 'latestPayment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('penyewa.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $vehicles = Vehicle::where('status', '!=', 'maintenance')
            ->orderBy('name')
            ->get();

        $selectedVehicleId = $request->integer('vehicle_id');

        return view('penyewa.bookings.create', compact('vehicles', 'selectedVehicleId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        if (!$vehicle->isAvailableBetween($validated['start_date'], $validated['end_date'])) {
            return back()
                ->withInput()
                ->withErrors(['vehicle_id' => 'Maaf, kendaraan tersebut sedang tidak tersedia atau sudah dipesan pada rentang tanggal yang dipilih.']);
        }

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $totalDays = $start->diffInDays($end) + 1;
        $totalPrice = $totalDays * (float) $vehicle->price_per_day;

        $booking = Booking::create([
            'booking_code' => 'RNT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'total_price' => $totalPrice,
            'pickup_location' => $validated['pickup_location'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('penyewa.bookings.show', $booking)
            ->with('success', 'Pemesanan sewa kendaraan berhasil dibuat dengan kode ' . $booking->booking_code . ' dan menunggu verifikasi Admin.');
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['vehicle', 'payments']);

        return view('penyewa.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan berstatus Menunggu Verifikasi yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('penyewa.bookings.index')
            ->with('success', 'Pemesanan ' . $booking->booking_code . ' telah dibatalkan.');
    }
}
