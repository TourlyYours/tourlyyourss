<x-app-layout>
    <div class="ty-page space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">Tour Packages</h1>
                <p class="mt-1 text-sm text-slate-500 md:text-base">Manage your agency offerings</p>
            </div>
            <a href="{{ route('agency.packages.create') }}" class="ty-btn-primary">+ Add Package</a>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($packages ?? collect() as $package)
                @php($badge = $package->visibility_status === 'published' ? 'Active' : 'Draft')
                @php($badgeClass = $badge === 'Active' ? 'bg-[#155DFC]/100' : 'bg-slate-400')
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="relative">
                        <img src="{{ \App\Support\ImageCatalog::itinerary($package->title, $package->agencyProfile?->province) }}" alt="{{ $package->title }}" class="h-44 w-full object-cover">
                        <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold text-white {{ $badgeClass }}">{{ $badge }}</span>
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">{{ $package->title }}</h3>
                                <p class="text-sm text-slate-500">{{ $package->duration_days }} {{ str('day')->plural($package->duration_days) }} · ₱{{ number_format((int) $package->price_from) }}/person</p>
                            </div>
                            <a href="{{ route('agency.packages.edit', $package) }}" class="ty-btn-secondary !px-2">⋮</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                    No tour packages yet.
                </div>
            @endforelse
        </div>

        @if ($packages)
            {{ $packages->links() }}
        @endif
    </div>
</x-app-layout>

