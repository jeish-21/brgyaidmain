@extends('superadmin.layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Superadmin / Dashboard')

@php
    $activeSidebar = 'dashboard';
@endphp

@section('content')
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1>System overview</h1>
            <p class="mb-0 text-secondary">Live citywide accounts, applications, barangays, and security activity.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('superadmin.applications.index') }}" class="btn btn-outline-primary">View applications</a>
            <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary" style="background: #4834d4; border-color: #4834d4;">Create Admin</a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-6 g-3 mb-4">
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Barangays</p>
                <p class="stat-value mb-0">{{ number_format($totalBarangays) }}</p>
                <p class="small text-secondary mb-0">{{ number_format($activeBarangays) }} active · {{ number_format($inactiveBarangays) }} inactive</p>
            </article>
        </div>
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Accounts</p>
                <p class="stat-value mb-0">{{ number_format($totalUsers) }}</p>
                <p class="small text-secondary mb-0">{{ number_format($activeUsers) }} active · {{ number_format($inactiveUsers) }} inactive</p>
            </article>
        </div>
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Applications</p>
                <p class="stat-value mb-0">{{ number_format($totalApplications) }}</p>
                <p class="small text-secondary mb-0">{{ number_format($pendingApplications) }} in review</p>
            </article>
        </div>
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Pending staff requests</p>
                <p class="stat-value mb-0">{{ number_format($pendingRequests) }}</p>
                <a class="small" href="{{ route('superadmin.adminverification.verification') }}">Review requests</a>
            </article>
        </div>
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Password reset requests</p>
                <p class="stat-value mb-0">{{ number_format($pendingPasswordResetApprovals) }}</p>
                <a class="small" href="{{ route('superadmin.password-reset-requests.index') }}">Review requests</a>
            </article>
        </div>
        <div class="col">
            <article class="stat-card h-100">
                <p class="stat-label mb-0">Recorded failed sign-ins · 24h</p>
                <p class="stat-value mb-0">{{ number_format($failedSignIns) }}</p>
                <p class="small mb-0 {{ $brokenAuditChains->isEmpty() ? 'text-success' : 'text-danger' }}">
                    {{ number_format($verifiedAuditChains) }}/{{ number_format($checkedAuditChains) }} audit chains verified
                </p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <section class="content-card h-100">
                <div class="content-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Application pipeline</h2>
                        <p class="small text-secondary mb-0">Live counts by recorded status across all barangays.</p>
                    </div>
                    <a href="{{ route('superadmin.applications.index') }}" class="small">Open applications</a>
                </div>
                <div class="p-3">
                    @if ($totalApplications === 0)
                        <p class="text-center text-secondary py-3 mb-0">No applications have been submitted.</p>
                    @endif
                    @foreach ($applicationStatusBreakdown as $item)
                        @php
                            $barWidth = $totalApplications > 0 ? ($item['total'] / $totalApplications) * 100 : 0;
                            $barColor = match ($item['status']) {
                                'Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs' => 'bg-warning',
                                'Verified', 'Shortlisted' => 'bg-info',
                                'Approved' => 'bg-success',
                                'Rejected' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between gap-3 mb-1 small">
                                <span>{{ $item['status'] }}</span>
                                <span class="fw-semibold">{{ number_format($item['total']) }}</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="{{ $item['status'] }}" aria-valuenow="{{ $item['total'] }}" aria-valuemin="0" aria-valuemax="{{ max(1, $totalApplications) }}" style="height: 8px;">
                                <div class="progress-bar {{ $barColor }}" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                    @endforeach
                    @if ($unassignedApplications > 0)
                        <p class="small text-warning-emphasis border-top pt-3 mb-0">
                            {{ number_format($unassignedApplications) }} application(s) have no barangay assignment and are excluded from barangay totals.
                        </p>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="content-card h-100">
                <div class="content-card-header">
                    <h2 class="h6 fw-bold mb-1">Account health</h2>
                    <p class="small text-secondary mb-0">Current account totals by role and activation status.</p>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3 py-2">Role</th>
                                <th class="py-2 text-end">Total</th>
                                <th class="py-2 text-end">Active</th>
                                <th class="px-3 py-2 text-end">Inactive</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($accountsByRole as $account)
                                <tr>
                                    <td class="px-3">{{ $account['role'] }}</td>
                                    <td class="text-end">{{ number_format($account['total']) }}</td>
                                    <td class="text-end text-success">{{ number_format($account['active']) }}</td>
                                    <td class="px-3 text-end">{{ number_format($account['inactive']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($adminsWithoutBarangay > 0)
                    <div class="mx-3 my-3 rounded border border-warning-subtle bg-warning-subtle p-3 small">
                        {{ number_format($adminsWithoutBarangay) }} Admin account(s) need a barangay assignment.
                        <a href="{{ route('superadmin.user.user', ['role' => 'admin']) }}">Review Admin accounts</a>
                    </div>
                @endif
                <div class="p-3 pt-0">
                    <a href="{{ route('superadmin.user.user') }}" class="btn btn-sm btn-outline-secondary">Manage accounts</a>
                </div>
            </section>
        </div>
    </div>

    <section class="content-card mb-4">
        <div class="content-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">Application submission trend</h2>
                <p class="small text-secondary mb-0">New applications by submission date · {{ $submissionPeriodLabel }}</p>
            </div>
            <a href="{{ route('superadmin.applications.index') }}" class="small">View all applications</a>
        </div>
        <div class="row g-3 p-3">
            <div class="col-sm-6 col-lg-3">
                <div class="rounded border p-3 h-100">
                    <div class="small text-secondary">Last 30 days</div>
                    <div class="fs-4 fw-bold">{{ number_format($current30DaySubmissions) }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rounded border p-3 h-100">
                    <div class="small text-secondary">Previous 30 days</div>
                    <div class="fs-4 fw-bold">{{ number_format($previous30DaySubmissions) }}</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rounded border p-3 h-100 d-flex flex-column justify-content-center">
                    <div class="small text-secondary">Change from previous period</div>
                    @if ($previous30DaySubmissions === 0)
                        <div class="fw-semibold">No previous applications to compare.</div>
                    @else
                        @php
                            $changeLabel = $submissionChange > 0 ? 'increase' : ($submissionChange < 0 ? 'decrease' : 'no change');
                            $changeColor = $submissionChange > 0 ? 'text-success' : ($submissionChange < 0 ? 'text-danger' : 'text-secondary');
                        @endphp
                        <div class="fw-semibold {{ $changeColor }}">
                            {{ number_format(abs($submissionChange)) }} {{ $changeLabel }}
                            ({{ number_format(abs($submissionChangePercent), 1) }}%)
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12">
                <div class="d-flex align-items-end gap-1 px-1" role="img" aria-label="Daily application submissions for the last 30 days" style="height: 120px;">
                    @foreach ($dailySubmissions as $day)
                        @php
                            $barHeight = $day['total'] > 0 ? max(5, ($day['total'] / $maxDailySubmissions) * 100) : 0;
                        @endphp
                        <div class="flex-fill h-100 d-flex align-items-end" title="{{ $day['label'] }}: {{ number_format($day['total']) }} application(s)">
                            <div class="w-100 bg-primary rounded-top" style="height: {{ $barHeight }}%; min-height: {{ $day['total'] > 0 ? '3px' : '0' }};"></div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between small text-secondary mt-1">
                    <span>{{ $dailySubmissions->first()['label'] }}</span>
                    <span>{{ $dailySubmissions->last()['label'] }}</span>
                </div>
                <p class="small text-secondary mb-0 mt-2">This measures submissions, not approvals; approval trend reporting requires recorded status-change history.</p>
            </div>
        </div>
    </section>

    <section class="content-card mb-4">
        <div class="content-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">Barangay overview</h2>
                <p class="small text-secondary mb-0">
                    @if ($barangayOverview->total() > 0)
                        Showing {{ $barangayOverview->firstItem() }}-{{ $barangayOverview->lastItem() }} of {{ number_format($barangayOverview->total()) }} matching barangays.
                    @else
                        No barangays match these filters.
                    @endif
                </p>
            </div>
            <a href="{{ route('superadmin.settings.sys-set') }}" class="small">Manage barangays</a>
        </div>
        <form method="GET" action="{{ route('superadmin.dashboard') }}" class="row g-2 align-items-end border-bottom p-3">
            <div class="col-md-6 col-lg-5">
                <label for="barangay-search" class="form-label small fw-semibold">Search barangays</label>
                <input
                    id="barangay-search"
                    type="search"
                    name="barangay_search"
                    value="{{ $barangayFilters['barangay_search'] ?? '' }}"
                    class="form-control form-control-sm"
                    maxlength="100"
                    placeholder="Enter a barangay name"
                >
            </div>
            <div class="col-md-4 col-lg-3">
                <label for="barangay-status" class="form-label small fw-semibold">Status</label>
                <select id="barangay-status" name="barangay_status" class="form-select form-select-sm">
                    <option value="">All statuses</option>
                    <option value="active" @selected(($barangayFilters['barangay_status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($barangayFilters['barangay_status'] ?? '') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                @if (filled($barangayFilters))
                    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-3">Barangay</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end">Admin accounts</th>
                        <th class="py-3 text-end">Applications</th>
                        <th class="px-3 py-3 text-end">Needs review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangayOverview as $barangay)
                        <tr>
                            <td class="px-3 fw-semibold">{{ $barangay->name }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $barangay->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $barangay->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($barangay->admin_accounts_count) }}</td>
                            <td class="text-end">{{ number_format($barangay->applications_count) }}</td>
                            <td class="px-3 text-end fw-semibold">{{ number_format($barangay->pending_applications_count) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-secondary">Try changing or clearing the filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($barangayOverview->hasPages())
            <div class="border-top p-3">{{ $barangayOverview->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="content-card h-100">
                <div class="content-card-header d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Latest system activity</h2>
                        <p class="small text-secondary mb-0">Latest 8 recorded events across all dates · {{ number_format($todayActivity) }} event(s) today.</p>
                    </div>
                    <a href="{{ route('superadmin.systemaudit.system') }}" class="small">All events</a>
                </div>
                <div class="p-3">
                    @forelse ($recentActivity as $event)
                        <div class="border-bottom py-3">
                            <div class="fw-semibold">{{ $event->description }}</div>
                            <div class="small text-secondary">
                                {{ $event->actor_name ?? 'Actor unavailable' }} · {{ $event->module }} · {{ $event->created_at->format('M d, Y g:i A') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-secondary py-4 mb-0">No audit activity has been recorded.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="content-card h-100">
                <div class="content-card-header d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Audit integrity</h2>
                        <p class="small text-secondary mb-0">Verified across {{ number_format($checkedAuditChains) }} system and barangay chains.</p>
                    </div>
                    <span class="badge rounded-pill {{ $brokenAuditChains->isEmpty() ? 'text-bg-success' : 'text-bg-danger' }}">
                        {{ $brokenAuditChains->isEmpty() ? 'All verified' : 'Attention needed' }}
                    </span>
                </div>
                <div class="p-3">
                    @if ($brokenAuditChains->isNotEmpty())
                        <p class="small text-danger">One or more chains failed validation. Investigate these scopes:</p>
                        @foreach ($brokenAuditChains->take(5) as $chain)
                            <div class="border-bottom py-2 small">
                                <span class="fw-semibold">{{ $chain['name'] }}</span>
                                <span class="text-secondary"> · first invalid record {{ $chain['first_invalid_id'] ?? 'chain state mismatch' }}</span>
                            </div>
                        @endforeach
                    @else
                        <p class="small text-success mb-0">Every checked system and barangay audit chain passed integrity verification.</p>
                    @endif
                    <a href="{{ route('superadmin.systemaudit.system') }}" class="btn btn-sm btn-outline-secondary mt-3">Open system audit</a>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="content-card">
                <div class="content-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Staff requests awaiting review</h2>
                        <p class="small text-secondary mb-0">Oldest pending requests are listed first.</p>
                    </div>
                    <a href="{{ route('superadmin.adminverification.verification') }}" class="small">Open verification queue</a>
                </div>
                <div class="p-3">
                    @forelse ($recentRequests as $accessRequest)
                        <div class="border-bottom py-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $accessRequest->user?->name ?? 'Account unavailable' }}</div>
                                    <div class="small text-secondary">{{ $accessRequest->user?->email ?? 'No account email available' }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-secondary">Submitted {{ $accessRequest->created_at->format('M d, Y') }}</div>
                                    <div class="small fw-semibold {{ $accessRequest->id === $oldestPendingRequest?->id && $oldestPendingRequestDays > 0 ? 'text-warning-emphasis' : 'text-secondary' }}">
                                        @php
                                            $requestAgeDays = (int) $accessRequest->created_at->diffInDays(now());
                                        @endphp
                                        {{ $requestAgeDays > 0 ? 'Waiting '.$requestAgeDays.' day'.($requestAgeDays === 1 ? '' : 's') : 'Waiting less than a day' }}
                                        @if ($accessRequest->id === $oldestPendingRequest?->id)
                                            · oldest
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-secondary py-3 mb-0">No staff access requests are waiting for review.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
