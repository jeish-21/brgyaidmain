@extends('admin.layouts.app')

@section('title', 'Role & Access Control')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'roles'])

    <div class="mx-auto max-w-6xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-lg font-bold text-slate-900">Existing system roles</h2>
            <p class="mt-1 text-sm text-slate-600">Role definitions are read-only here. This deployment uses the existing Student, Barangay Admin, and Super Admin roles; no new roles are being introduced.</p>
            <div class="mt-5 grid gap-3 md:grid-cols-3">
                @foreach ([
                    ['Student', 'Submits and tracks their own scholarship application.'],
                    ['Barangay Admin', 'Manages records within their assigned barangay.'],
                    ['Super Admin', 'Manages system-wide administration and barangay assignments.'],
                ] as [$role, $description])
                    <article class="rounded-xl border border-slate-200 p-4">
                        <h3 class="font-semibold text-slate-900">{{ $role }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $description }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5">
                <h2 class="font-bold text-slate-900">Barangay Admin accounts</h2>
                <p class="mt-1 text-sm text-slate-600">Live accounts assigned to your barangay. Role changes and account creation remain Super Admin controlled.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Name</th>
                            <th class="px-5 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold">Role</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Last sign-in</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($staff as $user)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                                <td class="px-5 py-3 text-slate-600">Barangay Admin</td>
                                <td class="px-5 py-3">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-emerald-50 text-emerald-700' => $user->is_active,
                                        'bg-slate-100 text-slate-600' => ! $user->is_active,
                                    ])>{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->last_login_at?->format('M j, Y g:i A') ?? 'Never recorded' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No Barangay Admin accounts are assigned to this barangay.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            Multi-factor authentication and delegated reviewer permissions are not implemented or reported as enabled.
        </section>
    </div>
@endsection
