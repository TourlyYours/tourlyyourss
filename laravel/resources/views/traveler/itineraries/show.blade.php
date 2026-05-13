<x-app-layout>
    @php
        $startDate = $itinerary->trip_start_date?->format('M j, Y');
        $endDate = $itinerary->trip_end_date?->format('M j, Y');
        $duration = (int) ($itinerary->total_days ?? 0);
        $durationText = $duration > 0 ? $duration.' '.\Illuminate\Support\Str::plural('day', $duration) : 'Flexible';

        $profileSnapshot = $itinerary->traveler_profile_snapshot ?? [];
        $travelStyle = ucwords(str_replace('_', ' ', (string) ($profileSnapshot['travel_style'] ?? 'balanced')));
        $interestList = collect($profileSnapshot['interests'] ?? [])
            ->filter()
            ->map(fn ($interest) => ucwords(str_replace('_', ' ', (string) $interest)))
            ->values();

        $estimated = is_array($itinerary->estimated_budget ?? null) ? $itinerary->estimated_budget : [];
        $transport = (int) ($estimated['transport'] ?? 0);
        $food = (int) ($estimated['food'] ?? 0);
        $fees = (int) ($estimated['fees'] ?? 0);
        $estimatedTotal = $transport + $food + $fees;
        $budgetMin = (int) ($itinerary->budget_min ?? 0);
        $budgetMax = (int) ($itinerary->budget_max ?? 0);
        $budgetPerPersonText = $budgetMin > 0 || $budgetMax > 0
            ? ('to ₱'.number_format($budgetMax > 0 ? $budgetMax : $budgetMin).' / person')
            : 'Flexible budget range';

        $days = $itinerary->days->sortBy('day_number')->values();
        $firstDayNumber = (int) ($days->first()?->day_number ?? 1);
        $timeFallbacks = ['07:00 AM', '10:00 AM', '12:00 PM', '03:00 PM', '06:00 PM'];
    @endphp

    <div class="ty-page w-full max-w-none space-y-4" x-data="{ activeDay: {{ $firstDayNumber }}, showAllAgencies: false }">
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="grid grid-cols-[34px_minmax(0,1fr)] items-start gap-x-3">
                    <a href="{{ route('traveler.itineraries.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="M15 18 9 12l6-6"></path>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold leading-tight text-slate-900 md:text-3xl">{{ $itinerary->title }}</h1>

                    <span></span>
                    <div class="mt-1 flex flex-wrap items-center gap-4 text-sm text-slate-600">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                <circle cx="12" cy="11" r="2.5"></circle>
                            </svg>
                            {{ $itinerary->destination_scope ?: 'CALABARZON' }}
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M8 2v4M16 2v4"></path>
                                <rect x="3" y="6" width="18" height="15" rx="2"></rect>
                            </svg>
                            {{ $startDate ?? 'Flexible date' }}@if ($endDate) – {{ $endDate }}@endif
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                            {{ $durationText }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    class="ty-btn-secondary !rounded-xl !px-4 !py-2 !text-sm !gap-2"
                    onclick="if (navigator.share) { navigator.share({ title: '{{ addslashes($itinerary->title) }}', url: window.location.href }); } else { navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard'); }"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="18" cy="5" r="3"></circle>
                        <circle cx="6" cy="12" r="3"></circle>
                        <circle cx="18" cy="19" r="3"></circle>
                        <path d="m8.6 13.5 6.8 3.9"></path>
                        <path d="m15.4 6.6-6.8 3.9"></path>
                    </svg>
                    Share
                </button>
                <a href="{{ route('traveler.itineraries.edit', $itinerary) }}" class="ty-btn-secondary !rounded-xl !px-4 !py-2 !text-sm !gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"></path>
                    </svg>
                    Edit
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <path d="M7 10 12 15 17 10"></path>
                        <path d="M12 15V3"></path>
                    </svg>
                    Save PDF
                </button>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1.85fr)_minmax(360px,1fr)]">
            <div class="space-y-3">
                <section class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-slate-700">
                    This itinerary was <span class="font-semibold text-slate-900">{{ $itinerary->source_type === 'ai_generated' ? 'AI-generated' : 'created' }}</span>
                    @if ($interestList->isNotEmpty())
                        based on your profile — <span class="font-semibold text-slate-900">{{ $travelStyle }}</span> style
                        & <span class="font-semibold text-slate-900">{{ $interestList->take(2)->join(' + ') }}</span> interests.
                    @else
                        using your profile preferences.
                    @endif
                </section>

                <div class="flex flex-wrap gap-2">
                    @foreach ($days as $day)
                        <button
                            type="button"
                            @click="activeDay = {{ (int) $day->day_number }}"
                            class="rounded-2xl border px-4 py-1.5 text-sm font-semibold transition"
                            :class="activeDay === {{ (int) $day->day_number }} ? 'border-[#2452C8] bg-[#2452C8] text-white' : 'border-slate-300 bg-white text-slate-600'"
                        >
                            Day {{ $day->day_number }}
                        </button>
                    @endforeach
                </div>

                @forelse ($days as $day)
                    <article
                        x-show="activeDay === {{ (int) $day->day_number }}"
                        x-cloak
                        class="rounded-2xl border border-slate-200 bg-white p-3.5"
                    >
                        <h2 class="text-lg font-bold text-slate-900">
                            Day {{ $day->day_number }}: {{ $day->title ?: 'Itinerary Plan' }}
                        </h2>

                        <div class="mt-2.5 space-y-2.5">
                            @forelse ($day->stops as $stop)
                                @php
                                    $badgeClasses = match ($stop->stop_type) {
                                        'adventure' => 'bg-orange-50 text-orange-700 border-orange-200',
                                        'food' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'leisure' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $timeLabel = $stop->start_time ?: ($timeFallbacks[$loop->index] ?? null);
                                @endphp

                                <div class="grid gap-2 sm:grid-cols-[90px_minmax(0,1fr)]">
                                    <div class="pt-1 text-sm font-semibold text-[#2452C8]">{{ $timeLabel ?: 'Planned' }}</div>
                                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-2xl font-bold text-slate-900">{{ $stop->title }}</h3>
                                            <span class="inline-flex rounded-full border px-2 py-0.5 text-xs font-semibold {{ $badgeClasses }}">
                                                {{ ucfirst((string) ($stop->stop_type ?: 'stop')) }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 text-sm text-slate-500">
                                            {{ $stop->destination?->city ?: $itinerary->destination_scope }}{{ $stop->destination?->province ? ', '.$stop->destination->province : '' }}
                                        </p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $stop->notes ?: 'Planned stop for this itinerary day.' }}</p>
                                    </article>
                                </div>
                            @empty
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-500">
                                    No stops added for this day yet.
                                </div>
                            @endforelse
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                        No itinerary days yet.
                    </div>
                @endforelse
            </div>

            <aside class="space-y-3.5">
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Estimated Budget</h3>
                    <p class="mt-1 text-3xl font-bold text-[#2452C8]">₱{{ number_format(max(0, $estimatedTotal)) }}</p>
                    <p class="text-sm leading-6 text-slate-500">{{ $budgetPerPersonText }}</p>

                    <div class="mt-3 space-y-1.5 text-sm leading-6">
                        <div class="flex items-center justify-between"><span class="text-slate-600">Transport</span><span class="font-semibold text-slate-900">₱{{ number_format($transport) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-slate-600">Food & Meals</span><span class="font-semibold text-slate-900">₱{{ number_format($food) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-slate-600">Entrance Fees</span><span class="font-semibold text-slate-900">₱{{ number_format($fees) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-slate-600">Accommodation (optional)</span><span class="font-semibold text-slate-900">₱{{ number_format(max(0, $budgetMax - $estimatedTotal)) }}</span></div>
                    </div>

                    <p class="mt-3 border-t border-slate-200 pt-2 text-xs leading-5 text-slate-400">Approximate estimates only. Actual costs may vary.</p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Recommended Agencies</h3>
                    <p class="text-sm leading-6 text-slate-500">Agencies matched to this itinerary using CBF similarity.</p>

                    @forelse ($recommendations as $package)
                        @php
                            $matchPercent = (int) ($package->match_percent ?? $package->match_score ?? 0);
                            $agency = $package->agencyProfile;
                        @endphp
                        <div
                            x-show="showAllAgencies || {{ $loop->index }} < 2"
                            x-cloak
                            class="rounded-2xl border border-slate-200 bg-white p-3"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-[#2452C8]">#{{ $loop->iteration }}</span>
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-[#2452C8]">{{ $matchPercent }}% match</span>
                            </div>
                            <h4 class="mt-2 text-base font-bold text-slate-900">{{ $agency?->agency_name ?: 'Verified Agency' }}</h4>
                            <p class="text-sm text-slate-500">{{ $agency?->province ?: 'CALABARZON' }}</p>
                            <p class="mt-0.5 text-sm font-medium text-[#2452C8]">{{ $package->title }}</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600 line-clamp-2">{{ $package->description ?: 'Specialized itinerary support for this route.' }}</p>

                            <div class="mt-2 flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-700">★ {{ number_format(4 + ($matchPercent / 100), 1) }}</p>
                                @if ($agency)
                                    <a href="{{ route('traveler.agencies.show', $agency) }}" class="text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">View Agency →</a>
                                @elseif ($package->contact_link)
                                    <a href="{{ $package->contact_link }}" target="_blank" class="text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">View Agency →</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-4 text-sm text-slate-500">
                            No matching agencies yet.
                        </div>
                    @endforelse

                    @if ($recommendations->count() > 2)
                        <div class="pt-1 text-right">
                            <button
                                type="button"
                                @click="showAllAgencies = !showAllAgencies"
                                class="text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]"
                            >
                                <span x-show="!showAllAgencies">View all agencies →</span>
                                <span x-show="showAllAgencies">Show less agencies</span>
                            </button>
                        </div>
                    @endif
                </article>
            </aside>
        </section>
    </div>
</x-app-layout>
