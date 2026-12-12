@extends('superadmin.layouts.app')

@section('title', 'Admin verification')
@section('breadcrumb', 'Superadmin / Admin Verification')

@php($activeSidebar = 'verification')

@section('content')
    <div class="page-heading">
        <h1>Admin verification</h1>
        <p class="mb-0 text-secondary">Review each staff request and proof before enabling Admin sign-in.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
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
                        <th class="px-4 py-3">Staff applicant</th>
                        <th class="py-3">Submitted</th>
                        <th class="py-3">Proof</th>
                        <th class="py-3">Status</th>
                        <th class="px-4 py-3">Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $accessRequest)
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ $accessRequest->user->name }}</div>
                                <div class="small text-secondary">{{ $accessRequest->user->email }}</div>
                                <div class="small text-secondary">{{ $accessRequest->user->barangay?->name ?? 'Barangay not assigned' }}</div>
                            </td>
                            <td class="text-nowrap">{{ $accessRequest->created_at->format('M d, Y g:i A') }}</td>
                            <td>
                                <a href="{{ route('superadmin.staff-access-requests.proof', $accessRequest) }}" class="btn btn-sm btn-outline-primary">
                                    View submitted proof
                                </a>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $accessRequest->status === 'approved' ? 'text-bg-success' : ($accessRequest->status === 'rejected' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                    {{ ucfirst($accessRequest->status) }}
                                </span>
                                @if ($accessRequest->rejection_reason)
                                    <div class="small text-secondary mt-1">{{ $accessRequest->rejection_reason }}</div>
                                @endif
                            </td>
                            <td class="px-4">
                                @if ($accessRequest->status === 'pending')
                                    <div class="d-flex flex-column gap-2">
                                        <form method="POST" action="{{ route('superadmin.staff-access-requests.approve', $accessRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">Approve Admin access</button>
                                        </form>
                                        <form method="POST" action="{{ route('superadmin.staff-access-requests.reject', $accessRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <label class="visually-hidden" for="rejection-reason-{{ $accessRequest->id }}">Reason for rejecting {{ $accessRequest->user->name }}</label>
                                            <textarea id="rejection-reason-{{ $accessRequest->id }}" name="rejection_reason" class="form-control form-control-sm mb-2" rows="2" maxlength="1000" placeholder="Reason required to reject" required></textarea>
                                            <button class="btn btn-sm btn-outline-danger">Reject request</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="small text-secondary">
                                        {{ $accessRequest->reviewer?->name ?? 'Reviewer unavailable' }}
                                        @if ($accessRequest->reviewed_at)
                                            · {{ $accessRequest->reviewed_at->format('M d, Y') }}
                                        @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-secondary">No staff access requests have been submitted.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-top p-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
