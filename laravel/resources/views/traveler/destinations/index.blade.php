<x-app-layout>
    <div class="ty-page space-y-3.5">
        <section class="rounded-2xl bg-emerald-600 px-5 py-4 text-white">
            <div class="flex items-start gap-2.5">
                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                    <circle cx="12" cy="10" r="2.5"></circle>
                </svg>
                <div>
                    <h1 class="text-[1.55rem] font-bold leading-tight">Explore Destinations</h1>
                    <p class="mt-1 max-w-2xl text-[0.98rem] text-emerald-50">
                        Discover approved destinations across CALABARZON and pick spots for your next itinerary.
                    </p>
                </div>
            </div>
        </section>

        <section class="space-y-2.5">
            <form method="GET" action="{{ route('traveler.destinations.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative min-w-[240px] flex-1 md:max-w-md">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input name="q" value="{{ $q }}" class="ty-input !py-2 pl-10 text-sm" placeholder="Search destinations...">
                </div>

                <select name="province" onchange="this.form.submit()" class="ty-input !w-auto !py-2 !pr-10 text-sm">
                    <option value="all" @selected(($selectedProvince ?? 'all') === 'all')>All Provinces</option>
                    @foreach (($provinceOptions ?? collect()) as $province)
                        <option value="{{ $province }}" @selected(($selectedProvince ?? 'all') === $province)>{{ $province }}</option>
                    @endforeach
                </select>

                <select name="category" onchange="this.form.submit()" class="ty-input !w-auto !py-2 !pr-10 text-sm">
                    <option value="all" @selected(($selectedCategory ?? 'all') === 'all')>All Categories</option>
                    @foreach (['Beach', 'Mountain', 'Adventure', 'Leisure', 'Culture', 'Food'] as $category)
                        <option value="{{ strtolower($category) }}" @selected(($selectedCategory ?? 'all') === strtolower($category))>{{ $category }}</option>
                    @endforeach
                </select>
            </form>
        </section>

        <section class="grid gap-3 xl:grid-cols-[minmax(0,1fr)_300px]">
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($destinations as $destination)
                    @php
                        $ratingAverage = (float) ($destination->approved_reviews_avg ?? 0);
                        $ratingCount = (int) ($destination->approved_reviews_count ?? 0);
                        $category = $destination->category ?: 'Leisure';
                    @endphp
                    <a href="{{ route('traveler.destinations.show', $destination) }}" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_4px_12px_rgba(15,23,42,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_10px_22px_rgba(15,23,42,0.09)]">
                        <div class="relative">
                            <img src="{{ \App\Support\ImageCatalog::resolve($destination->cover_image_url, \App\Support\ImageCatalog::destination($destination->name, $destination->province)) }}" alt="{{ $destination->name }}" class="h-32 w-full object-cover">
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ $category }}</span>
                        </div>
                        <div class="space-y-1.5 p-3">
                            <h3 class="line-clamp-2 text-base font-bold leading-tight text-slate-900">{{ $destination->name }}</h3>
                            <p class="flex items-center gap-1 text-[13px] text-slate-600">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                    <circle cx="12" cy="11" r="2.5"></circle>
                                </svg>
                                {{ $destination->province }}
                            </p>
                            <p class="line-clamp-2 text-[13px] text-slate-600">{{ $destination->short_description ?: 'No summary available yet.' }}</p>
                            <p class="flex items-center gap-1 text-[13px] font-semibold text-slate-700">
                                <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="m9.049 2.927 1.902 3.855 4.255.618-3.078 3 .726 4.236L9.05 12.64l-3.805 1.996.726-4.236-3.078-3 4.255-.618 1.9-3.855Z"></path>
                                </svg>
                                @if ($ratingCount > 0)
                                    {{ number_format($ratingAverage, 1) }} ({{ $ratingCount }})
                                @else
                                    New (0)
                                @endif
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500 md:col-span-2 xl:col-span-3">
                        No approved destinations yet.
                    </div>
                @endforelse
            </div>

            <aside class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5 xl:self-start">
                <p class="text-lg font-bold leading-tight text-blue-800">Plan Your Trip</p>
                <p class="mt-1.5 text-sm leading-6 text-slate-600">Save time by jumping straight to itinerary planning with your selected destinations.</p>

                <div class="mt-2.5 space-y-2">
                    <a href="{{ route('traveler.itineraries.create') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                        Generate AI Itinerary
                    </a>
                    <a href="{{ route('traveler.itineraries.index') }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        View My Itineraries
                    </a>
                </div>

                <div class="mt-3 rounded-xl bg-white p-3">
                    <p class="text-sm font-semibold text-slate-600">Quick Tips</p>
                    <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                        <li>Open 2-3 destinations to compare before generating.</li>
                        <li>Mix one major spot with nearby lighter stops.</li>
                        <li>Use short notes in AI Itinerary for better results.</li>
                    </ul>
                </div>
            </aside>
        </section>

        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            {{ $destinations->links() }}
        </div>
    </div>
</x-app-layout>

