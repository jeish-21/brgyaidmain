@php
    $items = [
        ['general', 'General Configuration', route('admin.settings.config')],
        ['cycle', 'Cycle & Budget Defaults', route('admin.settings.cycle')],
        ['review', 'Review Rules', route('admin.settings.review')],
        ['notifications', 'Notifications', route('admin.settings.notif')],
        ['roles', 'Role & Access Control', route('admin.settings.role')],
        ['system', 'System Security Logs', route('admin.settings.system')],
    ];
@endphp

<nav aria-label="Settings sections" class="mb-6 flex gap-2 overflow-x-auto rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
    @foreach ($items as [$key, $label, $url])
        <a href="{{ $url }}"
            @class([
                'whitespace-nowrap rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                'bg-indigo-50 text-indigo-700' => $active === $key,
                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => $active !== $key,
            ])
            @if ($active === $key) aria-current="page" @endif>
            {{ $label }}
        </a>
    @endforeach
</nav>
