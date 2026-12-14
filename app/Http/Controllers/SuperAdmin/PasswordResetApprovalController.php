<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PasswordResetApproval;
use App\Notifications\StudentPortalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        DB::transaction(function () use ($passwordResetApproval): void {
            $approval = PasswordResetApproval::with('user')
                ->whereKey($passwordResetApproval->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($approval->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This password reset request has already been reviewed.',
                ]);
            }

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
                'Password reset request approved for '.$approval->user->email.'.'
            );
        });

        return back()->with('success', 'Request approved. Tell the user to submit the forgot-password form again with the same email within 60 minutes to set a new password. No email was sent.');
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
