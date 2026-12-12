<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\StaffAccessRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class StaffAccessRequestController extends Controller
{
    public function create(): View
    {
        return view('auth.staff-request', [
            'barangays' => Barangay::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $existingUser = User::with('staffAccessRequest')->where('email', $value)->first();
                    $canResubmit = $existingUser
                        && $existingUser->role === 'admin'
                        && ! $existingUser->is_active
                        && $existingUser->staffAccessRequest?->status === 'rejected';

                    if ($existingUser && ! $canResubmit) {
                        $fail('This email is already in use or has a request that is still being reviewed.');
                    }
                },
            ],
            'barangay_id' => ['required', 'integer', Rule::exists('barangays', 'id')->where('is_active', true)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $proofPath = $request->file('proof')->store('staff-access-proofs', 'local');
        if (! $proofPath) {
            throw new RuntimeException('The staff proof file could not be stored.');
        }
        $oldProofPath = null;

        try {
            DB::transaction(function () use ($validated, $proofPath, &$oldProofPath): void {
                $user = User::where('email', $validated['email'])->lockForUpdate()->first();
                if ($user) {
                    $accessRequest = StaffAccessRequest::where('user_id', $user->id)
                        ->lockForUpdate()
                        ->first();

                    if ($user->role !== 'admin'
                        || $user->is_active
                        || $accessRequest?->status !== 'rejected') {
                        throw ValidationException::withMessages([
                            'email' => 'This email is already in use or has a request that is still being reviewed.',
                        ]);
                    }

                    $oldProofPath = $accessRequest->proof_path;
                    $user->update([
                        'name' => $validated['name'],
                        'password' => Hash::make($validated['password']),
                        'barangay_id' => $validated['barangay_id'],
                    ]);
                    $accessRequest->update([
                        'barangay_id' => $validated['barangay_id'],
                        'proof_path' => $proofPath,
                        'status' => 'pending',
                        'reviewed_by' => null,
                        'reviewed_at' => null,
                        'rejection_reason' => null,
                    ]);
                    $auditAction = 'resubmitted';
                } else {
                    $user = User::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'password' => Hash::make($validated['password']),
                        'barangay_id' => $validated['barangay_id'],
                    ]);
                    $user->forceFill([
                        'role' => 'admin',
                        'is_active' => false,
                    ])->save();

                    StaffAccessRequest::create([
                        'user_id' => $user->id,
                        'barangay_id' => $validated['barangay_id'],
                        'proof_path' => $proofPath,
                    ]);
                    $auditAction = 'created';
                }

                AuditLog::record($auditAction, 'staff_access', 'Staff access request '.$auditAction.' for '.$user->email.'.');
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($proofPath);
            throw $exception;
        }

        if ($oldProofPath) {
            Storage::disk('local')->delete($oldProofPath);
        }

        return redirect()->route('login')
            ->with('success', 'Staff access request submitted. Sign-in will be available only after Super Admin approval.');
    }
}
