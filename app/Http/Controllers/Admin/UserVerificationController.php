<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $query = User::where('role', User::ROLE_PENYEWA)->latest();

        if (in_array($status, [User::STATUS_PENDING, User::STATUS_APPROVED, User::STATUS_REJECTED], true)) {
            $query->where('account_status', $status);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    public function approve(User $user)
    {
        if (!$user->isPenyewa()) {
            return back()->with('error', 'Hanya akun penyewa yang dapat diverifikasi.');
        }

        $user->update([
            'account_status' => User::STATUS_APPROVED,
            'rejection_reason' => null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Akun penyewa {$user->name} telah disetujui.");
    }

    public function reject(Request $request, User $user)
    {
        if (!$user->isPenyewa()) {
            return back()->with('error', 'Hanya akun penyewa yang dapat diverifikasi.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $user->update([
            'account_status' => User::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Akun penyewa {$user->name} telah ditolak.");
    }
}
