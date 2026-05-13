<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">Itinerary Moderation</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review community-submitted itineraries before they go live.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                {{ $itineraries->where('moderation_status', 'pending')->count() }} pending review
            </span>
        </div>

        <form method="GET" action="{{ route('admin.moderation.itineraries') }}" class="flex flex-wrap gap-2">
            <input name="q" value="{{ $q }}" class="ty-input max-w-sm" placeholder="Search submissions...">
            <select name="status" class="ty-input max-w-[170px]">
                @foreach (['pending', 'draft', 'approved', 'rejected', 'all'] as $filter)
                    <option value="{{ $filter }}" @selected($status === $filter)>{{ ucfirst($filter) }}</option>
                @endforeach
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Itinerary Name</th>
                        <th class="px-4 py-3 font-semibold">Submitted By</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Days / Places</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($itineraries as $itinerary)
                        @php($places = $itinerary->days->sum('stops_count'))
                        @php($badgeClass = $itinerary->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($itinerary->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $itinerary->title }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $itinerary->user?->name ?? $itinerary->user?->email ?? 'Unknown' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $itinerary->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $itinerary->total_days }} days · {{ $places }} places</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($itinerary->moderation_status) }}</span></td>
                            <td class="px-4 py-3"><a href="{{ route('admin.moderation.itineraries.show', $itinerary) }}" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No itineraries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing {{ $itineraries->count() }} of {{ $itineraries->total() }} submissions</span>
                {{ $itineraries->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
