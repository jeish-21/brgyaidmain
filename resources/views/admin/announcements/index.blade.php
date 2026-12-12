@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('pageTitle', 'Announcements')
@section('activePage', 'announcements')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="mb-0 text-sm text-slate-600">Draft and publish notices for students.</p>
        <a href="{{ route('admin.announcements.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline">New announcement</a>
    </div>
    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Published</th><th class="px-4 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($announcements as $announcement)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $announcement->title }}</div>
                            <div class="mt-1 max-w-xl truncate text-xs text-slate-500">{{ $announcement->body }}</div>
                        </td>
                        <td class="px-4 py-3 capitalize">{{ $announcement->category }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $announcement->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $announcement->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $announcement->published_at?->format('M d, Y H:i') ?? '—' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="font-semibold text-indigo-700">Edit</a>
                            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST" class="inline" onsubmit="return confirm('Delete this announcement?')">
                                @csrf @method('DELETE')
                                <button class="ml-3 font-semibold text-rose-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No announcements yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t p-4">{{ $announcements->links() }}</div>
    </section>
@endsection
