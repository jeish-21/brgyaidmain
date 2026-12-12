<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required'],
            'role' => ['required', 'in:student,admin,superadmin'],
        ]);

        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
            'registration_status' => User::REGISTRATION_APPROVED,
        ])) {
            $account = User::where('email', $validated['email'])->first();
            $pendingApproval = $account
                && $account->role === 'student'
                && $account->registration_status === User::REGISTRATION_PENDING
                && Hash::check($validated['password'], $account->password);
            AuditLog::record(
                'failed_login',
                'auth',
                'Authentication attempt was rejected.',
                $account?->barangay_id
            );

            throw ValidationException::withMessages([
                'email' => $pendingApproval
                    ? 'Your account is pending approval. Please wait for the Super Admin to approve it before signing in.'
                    : trans('auth.failed'),
            ]);
        }

        $user = $request->user();

        if ($user->role !== $validated['role']) {
            AuditLog::record('failed_login', 'auth', 'Authentication attempt was rejected.');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'The selected account type does not match this account.',
            ]);
        }

        if ($user->role === 'admin' && ! $user->barangay_id) {
            AuditLog::record('failed_login', 'auth', 'Authentication attempt was rejected.');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'This Admin account needs a barangay assignment. Ask the Super Admin to assign one.',
            ]);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        AuditLog::record('login', 'auth', 'User signed in.');

        if ($user->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        AuditLog::record('logout', 'auth', 'User signed out.');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have successfully logged out.');
    }
}
