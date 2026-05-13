<x-app-layout>
    @php
        $matchPercent = min(99, max(85, 82 + ($agency->packages->count() * 3)));
        $subtitle = trim((string) ($agency->description ?? '')) !== ''
            ? ($agency->province ? 'Verified travel specialist in '.$agency->province : 'Verified CALABARZON travel agency')
            : 'Verified travel specialist in '.($agency->province ?: 'CALABARZON');

        $contactItems = collect([
            [
                'key' => 'contact_link',
                'target' => 'contact_link',
                'label' => 'Primary Contact',
                'value' => $agency->contact_link,
                'icon' => 'mail',
            ],
            [
                'key' => 'phone',
                'target' => 'phone',
                'label' => 'Phone / Viber',
                'value' => $agency->phone,
                'icon' => 'phone',
            ],
            [
                'key' => 'website',
                'target' => 'website',
                'label' => 'Website',
                'value' => $agency->website,
                'icon' => 'globe',
            ],
            [
                'key' => 'facebook',
                'target' => 'facebook',
                'label' => 'Facebook Page',
                'value' => $agency->facebook_url,
                'icon' => 'facebook',
            ],
        ])->filter(fn ($item) => filled($item['value']))->values();

        $packageNames = $agency->packages
            ->where('moderation_status', 'approved')
            ->where('visibility_status', 'published')
            ->pluck('title')
            ->values();
    @endphp

    <div class="ty-page space-y-4 pt-4 md:pt-5">
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="grid grid-cols-[34px_minmax(0,1fr)] items-start gap-x-3">
                    <a href="{{ route('traveler.agencies.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="M15 18 9 12l6-6"></path>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold leading-tight text-slate-900 md:text-[1.75rem]">{{ $agency->agency_name }}</h1>

                    <span></span>
                    <p class="mt-0.5 text-sm text-slate-600">{{ $subtitle }}</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-[#2452C8]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m12 3-1.9 3.9L6 8.1l3 3-.7 4.2L12 13l3.7 2.3-.7-4.2 3-3-4.1-1.2Z"></path>
                </svg>
                {{ $matchPercent }}% match
            </span>
        </section>

        <section class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_370px] xl:grid-cols-[minmax(0,0.9fr)_430px]">
            <div class="space-y-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-violet-50 text-3xl font-bold text-violet-700">
                            {{ strtoupper(substr($agency->agency_name, 0, 1)) }}
                        </span>
                        <div>
                            <p class="mt-0.5 inline-flex items-center gap-1.5 text-sm text-slate-500">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                    <circle cx="12" cy="11" r="2.5"></circle>
                                </svg>
                                {{ $agency->province ?: 'CALABARZON' }}, {{ $agency->region ?: 'CALABARZON' }}
                            </p>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $packageNames->count() }} published package{{ $packageNames->count() === 1 ? '' : 's' }} · {{ $matchPercent }}% profile match
                            </p>
                        </div>
                    </div>

                    <p class="mt-3 text-sm leading-7 text-slate-700">
                        {{ $agency->description ?: 'This agency offers curated travel packages with flexible options for solo travelers, groups, and weekend explorers.' }}
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="flex items-center gap-2 text-lg font-bold leading-tight text-slate-900">
                        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <path d="m3.3 7 8.7 5 8.7-5"></path>
                        </svg>
                        Available Packages ({{ $packageNames->count() }})
                    </h3>

                    <div class="mt-2">
                        @forelse ($packageNames as $index => $packageName)
                            <div class="flex items-center gap-3 py-2 @if (! $loop->last) border-b border-slate-100 @endif">
                                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-[#2452C8]">{{ $index + 1 }}</span>
                                <p class="text-base text-slate-900">{{ $packageName }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No published packages available yet.</p>
                        @endforelse
                    </div>
                </article>

                <article class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <h3 class="flex items-center gap-2 text-base font-bold text-amber-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>
                        All arrangements happen outside TourlyYours
                    </h3>
                    <p class="mt-1 text-sm leading-7 text-amber-800">
                        TourlyYours does not handle bookings, payments, or reservations. Use the contact links below to communicate directly with this agency. We are not responsible for transactions made outside the platform.
                    </p>
                </article>
            </div>

            <aside class="space-y-3">
                <article id="contact-links" class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="text-lg font-bold text-slate-900">Contact This Agency</h3>
                    <div class="mt-3 space-y-2.5">
                        @forelse ($contactItems as $item)
                            <a href="{{ route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => $item['target']]) }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 transition hover:bg-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500">
                                        @if ($item['icon'] === 'phone')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.66 2.62a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.46-1.23a2 2 0 0 1 2.11-.45c.84.32 1.72.54 2.62.66A2 2 0 0 1 22 16.92z"></path></svg>
                                        @elseif ($item['icon'] === 'globe')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                                        @elseif ($item['icon'] === 'facebook')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                                        @else
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                                        @endif
                                    </span>
                                    <div>
                                        <p class="text-xs text-slate-500">{{ $item['label'] }}</p>
                                        <p class="text-sm font-semibold text-slate-900">{{ $item['value'] }}</p>
                                    </div>
                                </div>
                                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M14 3h7v7"></path>
                                    <path d="M10 14 21 3"></path>
                                    <path d="M21 14v7h-7"></path>
                                    <path d="M3 10 14 21"></path>
                                </svg>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">No contact links available yet.</p>
                        @endforelse
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                    <p class="text-sm leading-7 text-slate-600">
                        This agency has been verified by TourlyYours administrators. Contact links are reviewed for accuracy.
                    </p>
                </article>

                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5">
                    <h3 class="text-lg font-bold leading-tight text-blue-800">Quick Agency Tips</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">
                        Compare 2-3 agencies before deciding, then message the one that best fits your route and budget.
                    </p>
                    <div class="mt-3 rounded-xl bg-white p-3">
                        <p class="text-sm font-semibold text-slate-600">Checklist</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li>Confirm inclusions and exclusions.</li>
                            <li>Ask if dates are flexible.</li>
                            <li>Request the final all-in cost.</li>
                        </ul>
                    </div>
                    <div class="mt-3 space-y-2">
                        <a href="{{ route('traveler.agencies.index') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Compare Other Agencies
                        </a>
                        <a href="{{ route('traveler.itineraries.index') }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Open My Itineraries
                        </a>
                    </div>
                </article>
            </aside>
        </section>
    </div>
</x-app-layout>
