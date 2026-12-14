<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PasswordResetApproval;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function requestApproval(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        $approvedResetUrl = null;

        if ($user) {
            DB::transaction(function () use ($user, &$approvedResetUrl): void {
                $lockedUser = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();

                // If a superadmin already approved this request recently, let the
                // account owner set a new password right away instead of making
                // them wait for a reset email that this system never sends.
                $expireMinutes = (int) config('auth.passwords.users.expire', 60);
                $approvedRequest = PasswordResetApproval::where('user_id', $lockedUser->getKey())
                    ->where('status', 'approved')
                    ->whereNotNull('reviewed_at')
                    ->where('reviewed_at', '>', now()->subMinutes($expireMinutes))
                    ->orderByDesc('reviewed_at')
                    ->first();

                if ($approvedRequest) {
                    $token = Password::createToken($lockedUser);
                    $approvedResetUrl = route('password.reset', [
                        'token' => $token,
                        'email' => $lockedUser->email,
                    ]);

                    return;
                }

                $pendingRequest = PasswordResetApproval::where('user_id', $lockedUser->getKey())
                    ->where('status', 'pending')
                    ->exists();

                if ($pendingRequest) {
                    return;
                }

                PasswordResetApproval::create([
                    'user_id' => $lockedUser->getKey(),
                    'status' => 'pending',
                ]);
                AuditLog::record(
                    'requested',
                    'password_reset',
                    'Password reset approval requested for '.$lockedUser->email.'.'
                );
            });
        }

        if ($approvedResetUrl) {
            return redirect($approvedResetUrl)->with(
                'status',
                'Your password reset request was approved. Set your new password below; this expires in 60 minutes.'
            );
        }

        return back()->with(
            'status',
            'If an account with that email exists, the request has been recorded. A superadmin must approve it first; after approval, submit this form again with the same email within 60 minutes to set a new password. No email will be sent.'
        );
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        $resetUser = null;

        $status = Password::reset(
            $validated,
            function (User $user, string $password) use (&$resetUser): void {
                $resetUser = $user;

                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            if ($resetUser) {
                PasswordResetApproval::where('user_id', $resetUser->getKey())
                    ->where('status', 'approved')
                    ->latest()
                    ->first()
                    ?->update(['status' => 'used']);
            }

            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
