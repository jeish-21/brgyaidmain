<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! auth()->check()) {
            abort(403, 'Unauthorized action.');
        }

        $user = auth()->user();
        $pendingStudentApproval = $user->role === 'student'
            && $user->registration_status !== User::REGISTRATION_APPROVED;
        if (! $user->is_active || $pendingStudentApproval) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => $pendingStudentApproval
                    ? 'This student account is awaiting approval.'
                    : 'This account has been deactivated.',
            ]);
        }

        if (auth()->user()->role !== $role) {
            abort(403, 'Unauthorized action.');
        }

        if ($role === 'admin' && ! auth()->user()->barangay_id) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'This Admin account needs a barangay assignment. Ask the Super Admin to assign one.',
            ]);
        }

        return $next($request);
    }
}
