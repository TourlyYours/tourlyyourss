<x-app-layout>
    @php
        $reviewItems = collect($reviews->items());
        $reviewCount = $reviews->total();
        $averageRating = $reviewItems->count() > 0 ? round($reviewItems->avg('rating'), 1) : 0;
    @endphp

    <div class="ty-page space-y-4">
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">My Reviews</h1>
                <p class="mt-0.5 text-sm text-slate-600">Ratings and feedback you posted for destinations.</p>
            </div>
            <a href="{{ route('traveler.destinations.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Review a Destination
            </a>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="space-y-3.5">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
                    <p class="text-sm leading-6 text-slate-700">
                        You’ve submitted <span class="font-semibold text-slate-900">{{ $reviewCount }}</span> review{{ $reviewCount === 1 ? '' : 's' }}
                        with an average rating of <span class="font-semibold text-slate-900">{{ number_format($averageRating, 1) }}</span> stars.
                    </p>
                </article>

                <div class="space-y-3">
                    @forelse ($reviews as $review)
                        <article class="rounded-2xl border border-slate-200 bg-white p-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 gap-3">
                                    <img src="{{ \App\Support\ImageCatalog::resolve($review->destination?->cover_image_url, \App\Support\ImageCatalog::destination($review->destination?->name, $review->destination?->province)) }}" alt="{{ $review->destination?->name }}" class="h-14 w-20 shrink-0 rounded-xl object-cover">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-base font-semibold text-slate-900">{{ $review->destination?->name ?? 'Destination' }}</h3>
                                        <p class="text-sm text-slate-500">{{ $review->destination?->province ?: 'CALABARZON' }}</p>
                                        <p class="mt-1 line-clamp-2 text-sm leading-6 text-slate-600">{{ $review->review ?: 'No text review provided.' }}</p>
                                        @if ($review->destination)
                                            <a href="{{ route('traveler.destinations.show', $review->destination) }}" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">
                                                Edit Review
                                                <span aria-hidden="true">→</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-[#2452C8]">
                                    {{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                            <p class="text-base font-semibold text-slate-700">No reviews yet.</p>
                            <p class="mt-1 text-sm text-slate-500">Start reviewing destinations you’ve visited to help other travelers plan better.</p>
                            <a href="{{ route('traveler.destinations.index') }}" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                                Browse Destinations
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    {{ $reviews->links() }}
                </div>
            </div>

            <aside class="w-full space-y-3.5 xl:sticky xl:top-5 xl:self-start">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5">
                    <h3 class="text-lg font-bold leading-tight text-blue-800">Review Tips</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Helpful reviews make planning easier for everyone.</p>
                    <div class="mt-3 rounded-xl bg-white p-3">
                        <p class="text-sm font-semibold text-slate-600">Keep Reviews Useful</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li>Share what you liked and what could improve.</li>
                            <li>Include timing, crowd level, and budget context.</li>
                            <li>Be specific and respectful in your feedback.</li>
                        </ul>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-3.5">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Quick Actions</h3>
                    <div class="mt-2 space-y-2">
                        <a href="{{ route('traveler.destinations.index') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Review Another Destination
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

