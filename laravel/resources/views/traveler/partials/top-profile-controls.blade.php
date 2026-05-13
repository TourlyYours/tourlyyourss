@php
    $notificationUnreadCount = collect($notifications ?? [])->where('unread', true)->count();
@endphp

<div class="pointer-events-none hidden lg:fixed lg:right-8 lg:top-4 lg:z-30 lg:block">
    <div class="pointer-events-auto flex items-center gap-3">
        <button
            type="button"
            class="relative inline-flex h-10 w-10 cursor-default items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm"
            aria-label="Notifications"
            title="Notifications"
        >
            <svg class="h-4 w-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 17h5l-1.4-1.4a2 2 0 0 1-.6-1.4V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
                <path d="M9 17a3 3 0 0 0 6 0"></path>
            </svg>
            @if ($notificationUnreadCount > 0)
                <span class="absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-[#2F47EA] px-1 text-[10px] font-bold text-white shadow">
                    {{ $notificationUnreadCount }}
                </span>
            @endif
        </button>

        <a href="{{ route('traveler.profile') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#2F47EA] text-sm font-bold text-white shadow-sm transition hover:bg-[#243ADE]" title="Go to profile">
            {{ strtoupper(substr(auth()->user()?->name ?? 'T', 0, 1)) }}
        </a>
    </div>
</div>
