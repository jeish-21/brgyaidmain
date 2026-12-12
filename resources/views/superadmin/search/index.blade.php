@extends('superadmin.layouts.app')

@section('title', 'Search results')
@section('breadcrumb', 'Superadmin / Search Results')

@php($activeSidebar = '')

@section('content')
    @php($displayTimezone = config('app.display_timezone') ?: 'Asia/Manila')
    <div class="page-heading">
        <h1>Search results</h1>
        <p class="mb-0 text-secondary">Results for <strong>“{{ $query }}”</strong></p>
    </div>

    @unless ($hasResults)
        <section class="content-card p-5 text-center">
            <h2 class="h5 fw-bold">No matches found</h2>
            <p class="mb-0 text-secondary">Try another name, email, audit action, or system section.</p>
        </section>
    @endunless

    @if ($pages->isNotEmpty())
        <section class="mb-4">
            <h2 class="mb-3 text-secondary small fw-bold text-uppercase">System sections</h2>
            <div class="row g-3">
                @foreach ($pages as $page)
                    <div class="col-md-6">
                        <a href="{{ $page['url'] }}" class="content-card d-block h-100 p-4 text-decoration-none text-dark">
                            <h3 class="h6 fw-bold">{{ $page['title'] }}</h3>
                            <p class="mb-0 small text-secondary">{{ $page['description'] }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($users->isNotEmpty())
        <section class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="h6 fw-bold mb-1">Accounts</h2>
                <p class="small text-secondary mb-0">Up to 10 matching accounts</p>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($users as $user)
                    <a href="{{ route('superadmin.user.user', ['search' => $user->email]) }}" class="list-group-item list-group-item-action d-flex flex-wrap align-items-center justify-content-between gap-3 p-3">
                        <div>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="small text-secondary">{{ $user->email }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge text-bg-primary text-capitalize">{{ $user->role }}</span>
                            <span class="{{ $user->is_active ? 'text-success' : 'text-secondary' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($auditLogs->isNotEmpty())
        <section class="content-card">
            <div class="content-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">Audit activity</h2>
                    <p class="small text-secondary mb-0">Up to 10 matching audit events</p>
                </div>
                <a href="{{ route('superadmin.systemaudit.system', ['search' => $query]) }}" class="small fw-semibold text-decoration-none">View matching logs <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($auditLogs as $log)
                    <div class="list-group-item p-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <p class="fw-semibold mb-0">{{ $log->description }}</p>
                            <time class="small text-secondary">{{ $log->created_at->copy()->setTimezone($displayTimezone)->format('M d, Y H:i') }}</time>
                        </div>
                        <p class="small text-secondary mb-0 mt-1">{{ $log->actor_name ?? $log->actor?->name ?? 'Actor unavailable' }} · {{ ucfirst($log->module) }} · {{ ucfirst($log->action) }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
