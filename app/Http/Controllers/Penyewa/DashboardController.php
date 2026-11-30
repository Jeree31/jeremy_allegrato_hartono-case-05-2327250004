<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'pending_bookings' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('user_id', $user->id)->where('status', 'approved')->count(),
            'available_vehicles' => Vehicle::where('status', 'tersedia')->count(),
        ];

        $recentBookings = Booking::with(['vehicle', 'latestPayment'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $announcements = Announcement::where('is_active', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('penyewa.dashboard', compact('user', 'stats', 'recentBookings', 'announcements'));
    }
}
