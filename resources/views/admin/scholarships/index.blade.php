@extends('admin.layouts.app')

@section('title', 'Scholarships')
@section('pageTitle', 'Scholarships')
@section('activePage', 'scholarships')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="mb-0 text-sm text-slate-600">Manage available scholarship programs.</p>
        <div class="flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.applications.index') }}">Applications</a>
            <a class="btn btn-primary" href="{{ route('admin.scholarships.create') }}">New scholarship</a>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success mb-0">{{ session('success') }}</div>@endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Name</th><th>Type</th><th>Amount</th><th>Deadline</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($scholarships as $scholarship)
                        <tr>
                            <td class="fw-semibold">{{ $scholarship->name }}</td>
                            <td>{{ $scholarship->scholarship_type }}</td>
                            <td>₱{{ number_format((float) $scholarship->amount, 2) }}</td>
                            <td>{{ $scholarship->deadline?->format('M d, Y') ?? '—' }}</td>
                            <td><span class="badge text-bg-secondary">{{ ucfirst($scholarship->status) }}</span></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.scholarships.show', $scholarship) }}">View</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.scholarships.edit', $scholarship) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}"
                                    onsubmit="return confirm('Delete this scholarship? Applications will keep their saved scholarship details.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-5 text-center text-muted">No scholarships found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $scholarships->links() }}</div>
    </div>
@endsection
