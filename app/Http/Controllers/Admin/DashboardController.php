<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\SystemAlert;
use App\Models\User;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_users' => User::where('role', User::ROLE_PENYEWA)->where('account_status', User::STATUS_PENDING)->count(),
            'approved_users' => User::where('role', User::ROLE_PENYEWA)->where('account_status', User::STATUS_APPROVED)->count(),
            'total_vehicles' => Vehicle::count(),
            'available_vehicles' => Vehicle::where('status', 'tersedia')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
            'active_announcements' => Announcement::where('is_active', true)->count(),
            'unresolved_alerts' => SystemAlert::where('is_resolved', false)->count(),
        ];

        $bookingChart = [
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];

        $recentBookings = Booking::with(['user', 'vehicle'])
            ->latest()
            ->take(5)
            ->get();

        $pendingUsers = User::where('role', User::ROLE_PENYEWA)
            ->where('account_status', User::STATUS_PENDING)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'bookingChart', 'recentBookings', 'pendingUsers'));
    }
}
