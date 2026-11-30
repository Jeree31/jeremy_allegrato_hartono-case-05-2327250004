<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovedPenyewaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isPenyewa() && $user->account_status !== User::STATUS_APPROVED) {
            return redirect()
                ->route('account.status')
                ->with('warning', 'Akun Anda belum disetujui Admin. Silakan pantau status verifikasi akun Anda di halaman ini.');
        }

        return $next($request);
    }
}
