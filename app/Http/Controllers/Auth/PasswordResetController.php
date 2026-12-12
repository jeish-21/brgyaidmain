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

        if ($user) {
            DB::transaction(function () use ($user): void {
                $lockedUser = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();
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

        return back()->with(
            'status',
            'If an account with that email exists, the request has been recorded. Contact a superadmin in person to verify your identity and complete the reset; no email will be sent.'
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

        $status = Password::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
