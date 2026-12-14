@extends('superadmin.layouts.app')

@section('title', 'Password reset requests')
@section('breadcrumb', 'Superadmin / Password Reset Requests')

@php($activeSidebar = 'password-resets')

@section('content')
    <div class="page-heading">
        <h1>Password reset requests</h1>
        <p class="mb-0 text-secondary">Approve a verified request to issue a one-time password reset link. No reset email is sent; show the link only to the account owner.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if (session('passwordResetUrl'))
        <div class="alert alert-warning" role="alert">
            <div class="fw-semibold">One-time password reset link &mdash; show only to the account owner. It expires in 60 minutes and works once:</div>
            <label class="visually-hidden" for="password-reset-url">One-time password reset link</label>
            <input id="password-reset-url" class="form-control mt-2" type="text" readonly value="{{ session('passwordResetUrl') }}" onclick="this.select()">
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <article class="stat-card mb-4">
        <p class="stat-label mb-0">Requests awaiting review</p>
        <p class="stat-value mb-0">{{ number_format($pendingCount) }}</p>
    </article>

    <section class="content-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">Account</th>
                        <th class="py-3">Requested</th>
                        <th class="py-3">Status</th>
                        <th class="px-4 py-3">Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $resetRequest)
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ $resetRequest->user->name }}</div>
                                <div class="small text-secondary">{{ $resetRequest->user->email }}</div>
                            </td>
                            <td class="text-nowrap">{{ $resetRequest->created_at->format('M d, Y g:i A') }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $resetRequest->status === 'approved' ? 'text-bg-success' : ($resetRequest->status === 'rejected' ? 'text-bg-danger' : ($resetRequest->status === 'used' ? 'text-bg-secondary' : 'text-bg-warning')) }}">
                                    {{ ucfirst($resetRequest->status) }}
                                </span>
                                @if ($resetRequest->rejection_reason)
                                    <div class="small text-secondary mt-1">{{ $resetRequest->rejection_reason }}</div>
                                @endif
                            </td>
                            <td class="px-4">
                                @if ($resetRequest->status === 'pending')
                                    <div class="d-flex flex-column gap-2">
                                        <form method="POST" action="{{ route('superadmin.password-reset-requests.approve', $resetRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">Approve &amp; issue reset link</button>
                                        </form>
                                        <form method="POST" action="{{ route('superadmin.password-reset-requests.reject', $resetRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <label class="visually-hidden" for="rejection-reason-{{ $resetRequest->id }}">Reason for rejecting {{ $resetRequest->user->name }}</label>
                                            <textarea id="rejection-reason-{{ $resetRequest->id }}" name="rejection_reason" class="form-control form-control-sm mb-2" rows="2" maxlength="1000" placeholder="Optional reason for rejection"></textarea>
                                            <button class="btn btn-sm btn-outline-danger">Reject request</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="small text-secondary">
                                        {{ $resetRequest->reviewer?->name ?? 'Reviewer unavailable' }}
                                        @if ($resetRequest->reviewed_at)
                                            · {{ $resetRequest->reviewed_at->format('M d, Y') }}
                                        @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-center text-secondary">No password reset requests have been submitted.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-top p-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
