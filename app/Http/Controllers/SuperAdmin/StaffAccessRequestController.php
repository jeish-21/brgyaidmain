<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\StaffAccessRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffAccessRequestController extends Controller
{
    public function index(): View
    {
        $requests = StaffAccessRequest::with(['user', 'reviewer'])
            ->latest()
            ->paginate(20);

        return view('superadmin.adminverification.verification', [
            'requests' => $requests,
            'pendingCount' => StaffAccessRequest::where('status', 'pending')->count(),
        ]);
    }

    public function proof(StaffAccessRequest $staffAccessRequest): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($staffAccessRequest->proof_path), 404);

        return Storage::disk('local')->download(
            $staffAccessRequest->proof_path,
            basename($staffAccessRequest->proof_path)
        );
    }

    public function approve(StaffAccessRequest $staffAccessRequest): RedirectResponse
    {
        DB::transaction(function () use ($staffAccessRequest): void {
            $request = StaffAccessRequest::with('user')
                ->whereKey($staffAccessRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This request has already been reviewed.',
                ]);
            }

            $request->user->forceFill([
                'role' => 'admin',
                'is_active' => true,
            ])->save();
            $request->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            AuditLog::record('approved', 'staff_access', 'Staff access request approved for '.$request->user->email.'.');
        });

        return back()->with('success', 'Staff access approved. The account can now sign in as Admin.');
    }

    public function reject(Request $request, StaffAccessRequest $staffAccessRequest): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $staffAccessRequest): void {
            $accessRequest = StaffAccessRequest::with('user')
                ->whereKey($staffAccessRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($accessRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This request has already been reviewed.',
                ]);
            }

            $accessRequest->user->forceFill(['is_active' => false])->save();
            $accessRequest->update([
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            AuditLog::record('rejected', 'staff_access', 'Staff access request rejected for '.$accessRequest->user->email.'.');
        });

        return back()->with('success', 'Staff access request rejected. The account remains inactive.');
    }
}
