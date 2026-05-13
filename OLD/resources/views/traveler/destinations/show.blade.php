<x-app-layout>
    @php
        $averageRating = (float) ($reviews->avg('rating') ?? 0);
        $reviewCount = (int) $reviews->count();
        $tags = collect($destination->tags ?? [])
            ->filter(fn ($tag) => is_string($tag) && trim($tag) !== '')
            ->map(fn ($tag) => ucwords(str_replace('_', ' ', $tag)))
            ->take(5)
            ->values();

        if ($tags->isEmpty()) {
            $tags = collect([$destination->category ?: 'Destination']);
        }

        $openHours = data_get($destination->open_hours, 'display')
            ?? data_get($destination->open_hours, 'daily')
            ?? 'Check local advisory';

        $costText = ($destination->estimated_cost_min || $destination->estimated_cost_max)
            ? 'Php '.number_format((int) ($destination->estimated_cost_min ?? 0)).' - '.number_format((int) ($destination->estimated_cost_max ?? $destination->estimated_cost_min ?? 0))
            : 'Varies by activity';

        $bestTime = in_array(strtolower((string) $destination->category), ['beach', 'adventure', 'mountain', 'nature'], true)
            ? 'November to May (dry season)'
            : 'Year-round (weekday mornings recommended)';

        $ratingBreakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(function (int $rating) use ($reviews, $reviewCount) {
            $count = $reviews->where('rating', $rating)->count();
            $percent = $reviewCount > 0 ? (int) round(($count / $reviewCount) * 100) : 0;

            return [$rating => ['count' => $count, 'percent' => $percent]];
        });
    @endphp

    <div class="ty-page space-y-5">
        <section class="space-y-1.5">
            <a href="{{ route('traveler.destinations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                Back
            </a>
            <h1 class="text-xl font-bold leading-tight text-slate-900">{{ $destination->name }}</h1>
            <p class="flex items-center gap-1.5 text-sm text-slate-600">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                    <circle cx="12" cy="10" r="2.5"></circle>
                </svg>
                {{ $destination->city ?: 'CALABARZON' }}, {{ $destination->province ?: 'CALABARZON' }}
            </p>
        </section>

        <section class="relative overflow-hidden rounded-2xl border border-slate-200">
            <img src="{{ \App\Support\ImageCatalog::resolve($destination->cover_image_url, \App\Support\ImageCatalog::destination($destination->name, $destination->province)) }}" alt="{{ $destination->name }}" class="h-[260px] w-full object-cover md:h-[330px]">

            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 bg-gradient-to-t from-slate-950/80 via-slate-900/30 to-transparent px-4 pb-4 pt-16 md:px-5">
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($tags as $tag)
                        <span class="rounded-full bg-white/25 px-2.5 py-1 text-[10px] font-medium text-white backdrop-blur">{{ $tag }}</span>
                    @endforeach
                </div>

                <div class="inline-flex items-center gap-2 rounded-xl bg-slate-950/70 px-3 py-2 text-white backdrop-blur">
                    <svg class="h-4 w-4 text-amber-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="m9.049 2.927 1.902 3.855 4.255.618-3.078 3 .726 4.236L9.05 12.64l-3.805 1.996.726-4.236-3.078-3 4.255-.618 1.9-3.855Z"></path>
                    </svg>
                    <span class="font-bold leading-none">{{ number_format($averageRating > 0 ? $averageRating : 4.8, 1) }}</span>
                    <span class="text-xs text-slate-200">({{ $reviewCount }})</span>
                </div>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_330px]">
            <div class="space-y-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 class="text-sm font-semibold leading-tight text-slate-900">About this Destination</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        {{ $destination->description ?: ($destination->short_description ?: 'No destination summary available yet.') }}
                    </p>

                    <div class="mt-4 grid gap-4 text-slate-700 md:grid-cols-2">
                        <div>
                            <p class="text-[10px] text-slate-500">Operating Hours</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-900">{{ $openHours }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-500">Best Time to Visit</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-900">{{ $bestTime }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[10px] text-slate-500">Entrance / Activity Fee</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-900">{{ $costText }}</p>
                        </div>
                    </div>
                </article>

                <article x-data="{ openReviewForm: @js($errors->any()), rating: @js((int) old('rating', $existingReview?->rating ?? 0)), hoverRating: 0 }" class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold leading-tight text-slate-900">Traveler Reviews</h3>
                        <button type="button" @click="openReviewForm = !openReviewForm" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs text-slate-700 transition hover:bg-slate-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                            </svg>
                            Write a Review
                        </button>
                    </div>

                    <form
                        x-show="openReviewForm"
                        x-cloak
                        method="POST"
                        action="{{ route('traveler.destinations.reviews.store', $destination) }}"
                        class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4"
                    >
                        @csrf
                        <p class="text-sm font-semibold text-slate-900">Share Your Experience</p>
                        <div class="mt-2">
                            <label class="mb-1 block text-xs text-slate-700">Your Rating</label>
                            <div class="flex items-center gap-1.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button
                                        type="button"
                                        @click="rating = {{ $i }}"
                                        @mouseenter="hoverRating = {{ $i }}"
                                        @mouseleave="hoverRating = 0"
                                        class="text-2xl leading-none transition hover:scale-105"
                                        :class="(hoverRating > 0 ? hoverRating : rating) >= {{ $i }} ? 'text-amber-400' : 'text-slate-300'"
                                        aria-label="Rate {{ $i }} star{{ $i > 1 ? 's' : '' }}"
                                    >
                                        ★
                                    </button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" :value="rating">
                            <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                        </div>
                        <div class="mt-3">
                            <label class="mb-1 block text-xs text-slate-700">Your Review</label>
                            <textarea name="review" rows="3" class="ty-input !bg-white text-sm" placeholder="Share what you experienced at this destination...">{{ old('review', $existingReview?->review) }}</textarea>
                            <x-input-error :messages="$errors->get('review')" class="mt-2" />
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-3">
                            <button type="button" @click="openReviewForm = false" class="text-sm font-semibold text-slate-700 transition hover:text-slate-900">Cancel</button>
                            <button class="rounded-xl bg-[#2F47EA] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#243ADE]">Submit Review</button>
                        </div>
                    </form>

                    <div class="mt-4 space-y-3">
                        @forelse ($reviews as $review)
                            <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $destination->name }}</p>
                                        <p class="text-sm text-slate-600">{{ $review->user?->name ?? 'Traveler' }}</p>
                                    </div>
                                    <p class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</p>
                                </div>
                                <p class="mt-1.5 text-sm leading-6 text-slate-600">{{ $review->review ?: 'No text provided.' }}</p>
                                <p class="mt-2 text-sm text-slate-400">{{ $review->created_at?->format('M d, Y') }}</p>
                            </article>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-5 text-sm text-slate-500">No reviews yet.</div>
                        @endforelse
                    </div>
                </article>
            </div>

            <div class="space-y-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="text-center">
                        <p class="text-4xl font-bold leading-none text-slate-900">{{ number_format($averageRating > 0 ? $averageRating : 4.8, 1) }}</p>
                        <p class="mt-2 text-amber-500">★★★★★</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $reviewCount }} reviews</p>
                    </div>

                    <div class="mt-4 space-y-2.5">
                        @foreach ([5, 4, 3, 2, 1] as $rating)
                            @php($row = $ratingBreakdown[$rating])
                            <div class="flex items-center gap-2 text-xs text-slate-600">
                                <span class="w-3">{{ $rating }}</span>
                                <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="m9.049 2.927 1.902 3.855 4.255.618-3.078 3 .726 4.236L9.05 12.64l-3.805 1.996.726-4.236-3.078-3 4.255-.618 1.9-3.855Z"></path>
                                </svg>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full rounded-full bg-amber-400" style="width: {{ $row['percent'] }}%"></div>
                                </div>
                                <span class="w-9 text-right">{{ $row['percent'] }}%</span>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-slate-500">Category</dt>
                            <dd class="text-sm font-semibold text-slate-900">{{ $destination->category ?: 'Leisure' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Province</dt>
                            <dd class="text-sm font-semibold text-slate-900">{{ $destination->province ?: 'CALABARZON' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">City</dt>
                            <dd class="text-sm font-semibold text-slate-900">{{ $destination->city ?: 'N/A' }}</dd>
                        </div>
                    </dl>
                </article>
            </div>
        </section>
    </div>
</x-app-layout>

