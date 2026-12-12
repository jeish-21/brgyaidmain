<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! ($user instanceof User)) {
            abort(403, 'Unauthorized action.');
        }

        $pendingStudentApproval = $user->role === 'student'
            && $user->registration_status !== User::REGISTRATION_APPROVED;
        if (! $user->is_active || $pendingStudentApproval) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => $pendingStudentApproval
                    ? 'This student account is awaiting approval.'
                    : 'This account has been deactivated.',
            ]);
        }

        if ($user->role !== $role) {
            abort(403, 'Unauthorized action.');
        }

        if ($role === 'admin' && ! $user->barangay_id) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'This Admin account needs a barangay assignment. Ask the Super Admin to assign one.',
            ]);
        }

        return $next($request);
    }
}
