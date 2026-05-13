<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div>
            <h1 class="ty-page-title !text-xl md:!text-2xl">Moderate Content</h1>
            <p class="ty-page-subtitle !text-xs md:!text-sm">Select a moderation category to review pending submissions.</p>
        </div>

        <section class="grid gap-4 lg:grid-cols-3">
            <article class="rounded-3xl border border-[#b9cefb] bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.06)]">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#155DFC]/10 text-[#155DFC]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                        <path d="M8 7h8M8 11h8M8 15h5"></path>
                    </svg>
                </div>
                <h2 class="text-[1.25rem] font-semibold leading-tight text-slate-900 md:text-[1.35rem]">Itinerary Moderation</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Review community-submitted travel itineraries for accuracy, completeness, and guideline compliance before publishing.</p>
                <div class="mt-4 grid grid-cols-3 gap-2 text-xs">
                    <span class="rounded-xl bg-amber-50 px-3 py-2.5 text-center text-amber-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>{{ $stats['itineraries']['pending'] }}</span><span class="mt-0.5 block">Pending</span></span>
                    <span class="rounded-xl bg-emerald-50 px-3 py-2.5 text-center text-emerald-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"></path></svg>{{ $stats['itineraries']['approved'] }}</span><span class="mt-0.5 block">Approved</span></span>
                    <span class="rounded-xl bg-rose-50 px-3 py-2.5 text-center text-rose-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6M15 9l-6 6"></path></svg>{{ $stats['itineraries']['rejected'] }}</span><span class="mt-0.5 block">Rejected</span></span>
                </div>
                <a href="{{ route('admin.moderation.itineraries') }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#155DFC] px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_22px_rgba(21,93,252,0.32)] transition hover:bg-[#104CCF]">Open Queue <span aria-hidden="true">→</span></a>
            </article>

            <article class="rounded-3xl border border-[#b9cefb] bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.06)]">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#155DFC]/10 text-[#155DFC]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                </div>
                <h2 class="text-[1.25rem] font-semibold leading-tight text-slate-900 md:text-[1.35rem]">Destination Moderation</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Evaluate user-submitted destination entries including photos, descriptions, geolocation, and category classification.</p>
                <div class="mt-4 grid grid-cols-3 gap-2 text-xs">
                    <span class="rounded-xl bg-amber-50 px-3 py-2.5 text-center text-amber-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>{{ $stats['destinations']['pending'] }}</span><span class="mt-0.5 block">Pending</span></span>
                    <span class="rounded-xl bg-emerald-50 px-3 py-2.5 text-center text-emerald-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"></path></svg>{{ $stats['destinations']['approved'] }}</span><span class="mt-0.5 block">Approved</span></span>
                    <span class="rounded-xl bg-rose-50 px-3 py-2.5 text-center text-rose-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6M15 9l-6 6"></path></svg>{{ $stats['destinations']['rejected'] }}</span><span class="mt-0.5 block">Rejected</span></span>
                </div>
                <a href="{{ route('admin.moderation.destinations') }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#155DFC] px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_22px_rgba(21,93,252,0.32)] transition hover:bg-[#104CCF]">Open Queue <span aria-hidden="true">→</span></a>
            </article>

            <article class="rounded-3xl border border-[#b9cefb] bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.06)]">
                <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#155DFC]/10 text-[#155DFC]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                        <path d="M7 6V4h10v2M8 11h8M8 15h5"></path>
                    </svg>
                </div>
                <h2 class="text-[1.25rem] font-semibold leading-tight text-slate-900 md:text-[1.35rem]">Agency Verification</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Verify travel agency registrations by reviewing business details, uploaded documents, and contact information.</p>
                <div class="mt-4 grid grid-cols-3 gap-2 text-xs">
                    <span class="rounded-xl bg-amber-50 px-3 py-2.5 text-center text-amber-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>{{ $stats['agencies']['pending'] }}</span><span class="mt-0.5 block">Pending</span></span>
                    <span class="rounded-xl bg-emerald-50 px-3 py-2.5 text-center text-emerald-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"></path></svg>{{ $stats['agencies']['approved'] }}</span><span class="mt-0.5 block">Approved</span></span>
                    <span class="rounded-xl bg-rose-50 px-3 py-2.5 text-center text-rose-700"><span class="flex items-center justify-center gap-1 text-sm font-bold"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6M15 9l-6 6"></path></svg>{{ $stats['agencies']['rejected'] }}</span><span class="mt-0.5 block">Rejected</span></span>
                </div>
                <a href="{{ route('admin.agency-verification') }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#155DFC] px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_22px_rgba(21,93,252,0.32)] transition hover:bg-[#104CCF]">Open Queue <span aria-hidden="true">→</span></a>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-4 py-3">
                <h2 class="text-lg font-bold text-slate-900">Recent Moderation Actions</h2>
            </div>
            <div>
                @forelse ($recentActions as $action)
                    @php($statusClass = str_contains(strtolower($action['status']), 'approved') ? 'bg-emerald-50 text-emerald-700' : (str_contains(strtolower($action['status']), 'rejected') ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                    <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3">
                        <div class="flex items-center gap-2 text-[13px]">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($action['status']) }}</span>
                            <span class="ty-chip">{{ $action['category'] }}</span>
                            <span class="font-medium text-slate-700">{{ $action['name'] }}</span>
                        </div>
                        <span class="text-xs text-slate-500">{{ $action['time']->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="px-4 py-6 text-slate-500">No recent actions.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
