<x-app-layout>
    <div class="ty-page space-y-4">
        <a href="{{ route('traveler.destinations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">← Back to Destinations</a>

        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <img src="{{ \App\Support\ImageCatalog::resolve($destination->cover_image_url, \App\Support\ImageCatalog::destination($destination->name, $destination->province)) }}" alt="{{ $destination->name }}" class="h-52 w-full object-cover">
            <div class="space-y-3 p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">{{ $destination->name }}</h1>
                        <p class="text-slate-500">{{ $destination->province }}, {{ $destination->region ?: 'CALABARZON' }}</p>
                    </div>
                    <span class="rounded-xl bg-[#155DFC]/10 px-3 py-2 text-lg font-bold text-[#155DFC]">★ {{ number_format($reviews->avg('rating') ?: 4.8, 1) }}</span>
                </div>
                <p class="max-w-4xl text-slate-600">{{ $destination->description ?: $destination->short_description }}</p>
            </div>
        </article>

        <section class="ty-card">
            <h2 class="text-xl font-bold text-slate-900">Write a Review</h2>
            <form method="POST" action="{{ route('traveler.destinations.reviews.store', $destination) }}" class="mt-3 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Your rating</label>
                    <select name="rating" class="ty-input max-w-xs">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', $existingReview?->rating) == $i)>{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                    <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                </div>
                <div>
                    <textarea name="review" rows="3" class="ty-input" placeholder="Share your experience...">{{ old('review', $existingReview?->review) }}</textarea>
                    <x-input-error :messages="$errors->get('review')" class="mt-2" />
                </div>
                <button class="ty-btn-primary">Submit Review</button>
            </form>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900">Reviews ({{ $reviews->count() }})</h2>
            @forelse ($reviews as $review)
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="font-semibold text-slate-900">{{ $review->user?->name ?? 'Traveler' }}</p>
                        <p class="text-[#155DFC]">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</p>
                    </div>
                    <p class="text-slate-600">{{ $review->review ?: 'No text provided.' }}</p>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">No reviews yet.</div>
            @endforelse
        </section>
    </div>
</x-app-layout>

