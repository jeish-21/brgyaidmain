@extends('superadmin.layouts.app')

@section('title', 'User management')
@section('breadcrumb', 'Superadmin / User Management')

@php($activeSidebar = 'users')

@section('content')
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1>Account management</h1>
            <p class="mb-0 text-secondary">Review pending user registrations and manage account access. Users cannot sign in until approved here. Changes are audited.</p>
        </div>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary" style="background: #4834d4; border-color: #4834d4;">
            <i class="bi bi-person-plus me-1"></i> Create Admin
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <article class="stat-card">
                <p class="stat-label mb-0">Accounts</p>
                <p class="stat-value mb-0">{{ number_format($totalUsers) }}</p>
            </article>
        </div>
        <div class="col-md-3">
            <article class="stat-card">
                <p class="stat-label mb-0">Active admins</p>
                <p class="stat-value mb-0">{{ number_format($activeAdmins) }}</p>
            </article>
        </div>
        <div class="col-md-3">
            <article class="stat-card">
                <p class="stat-label mb-0">Pending user approvals</p>
                <a class="stat-value mb-0 d-inline-block text-decoration-none" href="{{ route('superadmin.user.user', ['status' => 'pending']) }}">
                    {{ number_format($pendingStudentApprovals) }}
                </a>
                <a class="small d-block" href="{{ route('superadmin.user.user', ['status' => 'pending']) }}">Review pending</a>
            </article>
        </div>
        <div class="col-md-3">
            <article class="stat-card">
                <p class="stat-label mb-0">Inactive accounts</p>
                <p class="stat-value mb-0">{{ number_format($inactiveUsers) }}</p>
            </article>
        </div>
    </div>

    <form method="GET" class="content-card mb-4 p-3 d-flex flex-wrap align-items-center gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search name or email" aria-label="Search name or email" class="form-control flex-grow-1" style="min-width: 220px; max-width: 420px;">
        <select name="role" class="form-select" aria-label="Filter by role" style="width: auto; min-width: 150px;">
            <option value="">All roles</option>
            @foreach (['student', 'admin', 'superadmin'] as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ $role === 'student' ? 'User' : ucfirst($role) }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" aria-label="Filter by status" style="width: auto; min-width: 150px;">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending approval</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button class="btn btn-primary px-4" style="background: #4834d4; border-color: #4834d4;">Filter</button>
    </form>

    <section class="content-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">Account</th>
                        <th class="py-3">Role / barangay</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Last sign-in</th>
                        <th class="px-4 py-3">Access controls</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $account)
                        <tr>
                            @php($pendingApproval = $account->role === 'student' && $account->registration_status === \App\Models\User::REGISTRATION_PENDING)
                            <td class="px-4">
                                <div class="fw-semibold">{{ $account->name }}</div>
                                <div class="small text-secondary">{{ $account->email }}</div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('superadmin.users.role.update', $account) }}" class="d-flex flex-wrap align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" aria-label="Role for {{ $account->name }}" style="width: auto;" @disabled($account->is(auth()->user()) || $pendingApproval)>
                                        @foreach (['student', 'admin', 'superadmin'] as $role)
                                            <option value="{{ $role }}" @selected($account->role === $role)>{{ $role === 'student' ? 'User' : ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                    <select name="barangay_id" class="form-select form-select-sm" aria-label="Barangay for {{ $account->name }}" style="width: auto;" @disabled($account->is(auth()->user()) || $pendingApproval)>
                                        <option value="">Unassigned / global</option>
                                        @foreach ($barangays as $barangay)
                                            <option value="{{ $barangay->id }}" @selected($account->barangay_id === $barangay->id)>{{ $barangay->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($pendingApproval)
                                        <span class="small text-secondary">Approve before managing role</span>
                                    @elseif (! $account->is(auth()->user()))
                                        <button class="btn btn-sm btn-outline-primary">Save</button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $pendingApproval ? 'text-bg-warning' : ($account->is_active ? 'text-bg-success' : 'text-bg-secondary') }}">
                                    {{ $pendingApproval ? 'Pending approval' : ($account->is_active ? 'Active' : 'Inactive') }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $account->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</td>
                            <td class="px-4">
                                @unless ($account->is(auth()->user()))
                                    <div class="d-flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('superadmin.users.status.toggle', $account) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-link p-0 text-decoration-none">{{ $pendingApproval ? 'Approve' : ($account->is_active ? 'Deactivate' : 'Activate') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('superadmin.users.destroy', $account) }}" onsubmit="return confirm('Permanently delete this account?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-link p-0 text-danger text-decoration-none">Delete</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="small text-secondary">Current account</span>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-secondary">No accounts match this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-top p-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
