<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">Destination Moderation</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review and approve user-submitted destinations across CALABARZON.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                {{ $destinations->where('moderation_status', 'pending')->count() }} pending review
            </span>
        </div>

        <form method="GET" action="{{ route('admin.moderation.destinations') }}" class="flex flex-wrap gap-2">
            <input name="q" value="{{ $q }}" class="ty-input max-w-sm" placeholder="Search destinations...">
            <select name="province" class="ty-input max-w-[170px]">
                <option value="all" @selected($province === 'all')>All Provinces</option>
                @foreach ($provinces as $provinceName)
                    <option value="{{ $provinceName }}" @selected($province === $provinceName)>{{ $provinceName }}</option>
                @endforeach
            </select>
            <select name="status" class="ty-input max-w-[170px]">
                @foreach (['pending', 'approved', 'rejected', 'all'] as $filter)
                    <option value="{{ $filter }}" @selected($status === $filter)>{{ ucfirst($filter) }}</option>
                @endforeach
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Destination Name</th>
                        <th class="px-4 py-3 font-semibold">Province</th>
                        <th class="px-4 py-3 font-semibold">Category</th>
                        <th class="px-4 py-3 font-semibold">Submitted By</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destinations as $destination)
                        @php($badgeClass = $destination->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($destination->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $destination->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $destination->province }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{{ $destination->category }}</span></td>
                            <td class="px-4 py-3 text-slate-600">{{ $destination->creator?->name ?? $destination->creator?->email ?? 'Unknown' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $destination->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($destination->moderation_status) }}</span></td>
                            <td class="px-4 py-3"><a href="{{ route('admin.moderation.destinations.show', $destination) }}" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No destinations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing {{ $destinations->count() }} of {{ $destinations->total() }} submissions</span>
                {{ $destinations->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
