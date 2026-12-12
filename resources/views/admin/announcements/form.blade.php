@extends('admin.layouts.app')

@section('title', $announcement->exists ? 'Edit Announcement' : 'New Announcement')
@section('pageTitle', $announcement->exists ? 'Edit Announcement' : 'New Announcement')
@section('activePage', 'announcements')

@section('content')
<div class="max-w-3xl space-y-6">
    <header>
        <a href="{{ route('admin.announcements.index') }}" class="text-sm font-semibold text-indigo-700">← Announcements</a>
        <h1 class="mt-3 text-2xl font-bold">{{ $announcement->exists ? 'Edit announcement' : 'Create announcement' }}</h1>
    </header>
    <form method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="space-y-5 rounded-xl border bg-white p-6">
        @csrf
        @if ($announcement->exists) @method('PUT') @endif
        <div>
            <label for="title" class="mb-1 block text-sm font-semibold">Title</label>
            <input id="title" name="title" required maxlength="255" value="{{ old('title', $announcement->title) }}" class="w-full rounded-lg border-slate-300">
            @error('title') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="category" class="mb-1 block text-sm font-semibold">Category</label>
            <select id="category" name="category" required class="w-full rounded-lg border-slate-300">
                @foreach (['general', 'urgent', 'deadline', 'policy'] as $category)
                    <option value="{{ $category }}" @selected(old('category', $announcement->category ?: 'general') === $category)>{{ ucfirst($category) }}</option>
                @endforeach
            </select>
            @error('category') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="body" class="mb-1 block text-sm font-semibold">Announcement text</label>
            <textarea id="body" name="body" required rows="8" maxlength="10000" class="w-full rounded-lg border-slate-300">{{ old('body', $announcement->body) }}</textarea>
            @error('body') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-3 text-sm font-semibold">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published)) class="rounded border-slate-300 text-indigo-700">
            Publish now (visible to students)
        </label>
        @error('is_published') <p class="text-sm text-rose-700">{{ $message }}</p> @enderror
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.announcements.index') }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</a>
            <button class="rounded-lg bg-indigo-700 px-5 py-2 text-sm font-semibold text-white">Save announcement</button>
        </div>
    </form>
</div>
@endsection
