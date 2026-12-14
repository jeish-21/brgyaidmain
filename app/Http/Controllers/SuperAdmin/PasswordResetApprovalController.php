<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PasswordResetApproval;
use App\Notifications\StudentPortalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetApprovalController extends Controller
{
    public function index(): View
    {
        return view('superadmin.password-reset-requests.index', [
            'requests' => PasswordResetApproval::with(['user', 'reviewer'])
                ->latest()
                ->paginate(20),
            'pendingCount' => PasswordResetApproval::where('status', 'pending')->count(),
        ]);
    }

    public function approve(PasswordResetApproval $passwordResetApproval): RedirectResponse
    {
        $resetUrl = null;

        DB::transaction(function () use ($passwordResetApproval, &$resetUrl): void {
            $approval = PasswordResetApproval::with('user')
                ->whereKey($passwordResetApproval->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($approval->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This password reset request has already been reviewed.',
                ]);
            }

            // Issue a one-time Laravel password reset token. The plain token is
            // only exposed in the redirect flash below; the broker stores a hash.
            $token = Password::createToken($approval->user);
            $resetUrl = route('password.reset', [
                'token' => $token,
                'email' => $approval->user->email,
            ]);

            if ($approval->user->role === 'student') {
                $approval->user->notify(StudentPortalNotification::passwordResetDecision(true));
            }

            $approval->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            AuditLog::record(
                'approved',
                'password_reset',
                'Password reset request approved and one-time reset link issued for '.$approval->user->email.'.'
            );
        });

        return back()
            ->with('success', 'Request approved. Show the one-time reset link below only to the account owner; it expires in 60 minutes. No email was sent.')
            ->with('passwordResetUrl', $resetUrl);
    }

    public function reject(Request $request, PasswordResetApproval $passwordResetApproval): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $passwordResetApproval): void {
            $approval = PasswordResetApproval::with('user')
                ->whereKey($passwordResetApproval->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($approval->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This password reset request has already been reviewed.',
                ]);
            }

            $approval->update([
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'] ?? null,
            ]);

            if ($approval->user->role === 'student') {
                $approval->user->notify(StudentPortalNotification::passwordResetDecision(false));
            }

            AuditLog::record(
                'rejected',
                'password_reset',
                'Password reset request rejected for '.$approval->user->email.'.'
            );
        });

        return back()->with('success', 'Password reset request rejected.');
    }
}
