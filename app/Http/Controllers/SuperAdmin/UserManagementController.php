<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function create(): View
    {
        return view('superadmin.user.create', [
            'barangays' => Barangay::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:student,admin,superadmin'],
            'status' => ['nullable', 'in:pending,active,inactive'],
        ]);

        $users = User::with('barangay')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['role'] ?? null, fn ($query, string $role) => $query->where('role', $role))
            ->when(($filters['status'] ?? null) === 'pending', fn ($query) => $query
                ->where('role', 'student')
                ->where('registration_status', User::REGISTRATION_PENDING))
            ->when(($filters['status'] ?? null) === 'active', fn ($query) => $query->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn ($query) => $query
                ->where('is_active', false)
                ->where('registration_status', '!=', User::REGISTRATION_PENDING))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('superadmin.user.user', [
            'users' => $users,
            'barangays' => Barangay::where('is_active', true)->orderBy('name')->get(),
            'totalUsers' => User::count(),
            'activeAdmins' => User::where('role', 'admin')->where('is_active', true)->count(),
            'inactiveUsers' => User::where('is_active', false)
                ->where('registration_status', '!=', User::REGISTRATION_PENDING)
                ->count(),
            'pendingStudentApprovals' => User::where('role', 'student')
                ->where('registration_status', User::REGISTRATION_PENDING)
                ->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'barangay_id' => ['required', 'integer', Rule::exists('barangays', 'id')->where('is_active', true)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = new User;
            $user->forceFill([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'barangay_id' => $validated['barangay_id'],
                'role' => 'admin',
                'is_active' => true,
            ])->save();
        });

        return redirect()->route('superadmin.user.user')
            ->with('success', 'Admin account created.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:student,admin,superadmin'],
            'barangay_id' => ['nullable', 'integer', Rule::exists('barangays', 'id')->where('is_active', true)],
        ]);

        DB::transaction(function () use ($data, $request, $user): void {
            $activeSuperadmins = User::where('role', 'superadmin')
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $target = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($target->registration_status === User::REGISTRATION_PENDING && $data['role'] !== 'student') {
                throw ValidationException::withMessages([
                    'role' => 'Approve the student registration before changing its role.',
                ]);
            }

            if ($target->is($request->user()) && $data['role'] !== 'superadmin') {
                throw ValidationException::withMessages([
                    'role' => 'You cannot remove your own superadmin access.',
                ]);
            }

            if ($target->role === 'superadmin'
                && $target->is_active
                && $data['role'] !== 'superadmin'
                && $activeSuperadmins->count() <= 1) {
                throw ValidationException::withMessages([
                    'role' => 'The last active superadmin cannot be demoted.',
                ]);
            }

            $barangayId = $data['barangay_id'] ?? $target->barangay_id;
            if ($data['role'] === 'admin' && ! $barangayId) {
                throw ValidationException::withMessages([
                    'barangay_id' => 'Assign a barangay before granting Admin access.',
                ]);
            }

            $target->forceFill([
                'role' => $data['role'],
                'barangay_id' => $data['role'] === 'superadmin'
                    ? null
                    : ($data['barangay_id'] ?? $target->barangay_id),
            ])->save();
            AuditLog::record('updated', 'user_management', 'Account role or barangay assignment updated for '.$target->email.'.');
        });

        return back()->with('success', 'Account role updated.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $isActive = DB::transaction(function () use ($request, $user): bool {
            $activeSuperadmins = User::where('role', 'superadmin')
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $target = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if (! $target->is_active && $target->staffAccessRequest()
                ->whereIn('status', ['pending', 'rejected'])
                ->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Staff accounts with pending or rejected requests can only be activated through an approved verification request.',
                ]);
            }

            if ($target->is($request->user()) && $target->is_active) {
                throw ValidationException::withMessages([
                    'status' => 'You cannot deactivate your own account.',
                ]);
            }

            if ($target->role === 'superadmin'
                && $target->is_active
                && $activeSuperadmins->count() <= 1) {
                throw ValidationException::withMessages([
                    'status' => 'The last active superadmin cannot be deactivated.',
                ]);
            }

            $isPendingRegistration = $target->role === 'student'
                && $target->registration_status === User::REGISTRATION_PENDING;
            $target->forceFill([
                'is_active' => $isPendingRegistration ? true : ! $target->is_active,
                'registration_status' => $isPendingRegistration
                    ? User::REGISTRATION_APPROVED
                    : $target->registration_status,
            ])->save();
            AuditLog::record(
                $isPendingRegistration ? 'approved' : ($target->is_active ? 'activated' : 'deactivated'),
                'user_management',
                $isPendingRegistration
                    ? 'Student registration approved for '.$target->email.'.'
                    : 'Account '.($target->is_active ? 'activated' : 'deactivated').' for '.$target->email.'.'
            );

            return $target->is_active;
        });

        return back()->with('success', $isActive ? 'Account activated.' : 'Account deactivated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $proofPath = DB::transaction(function () use ($request, $user): ?string {
            $activeSuperadmins = User::where('role', 'superadmin')
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $target = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($target->is($request->user())) {
                throw ValidationException::withMessages([
                    'user' => 'You cannot delete your own account.',
                ]);
            }

            if ($target->role === 'superadmin'
                && $target->is_active
                && $activeSuperadmins->count() <= 1) {
                throw ValidationException::withMessages([
                    'user' => 'The last active superadmin cannot be deleted.',
                ]);
            }

            $path = $target->staffAccessRequest()->value('proof_path');
            $target->delete();

            return $path;
        });

        if ($proofPath) {
            Storage::disk('local')->delete($proofPath);
        }

        return back()->with('success', 'Account deleted.');
    }
}
