<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div>
            <h1 class="ty-page-title">Package Moderation</h1>
            <p class="ty-page-subtitle">Review agency package visibility and moderation status before publication.</p>
        </div>

        <form method="GET" action="{{ route('admin.moderation.packages') }}" class="flex flex-wrap gap-2">
            <input name="q" value="{{ $q }}" class="ty-input max-w-sm" placeholder="Search packages or agencies">
            <select name="status" class="ty-input max-w-[170px]">
                @foreach (['pending', 'approved', 'rejected', 'all'] as $filter)
                    <option value="{{ $filter }}" @selected($status === $filter)>{{ ucfirst($filter) }}</option>
                @endforeach
            </select>
            <button class="ty-btn-secondary">Apply</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Package</th>
                        <th class="px-4 py-3 font-semibold">Agency</th>
                        <th class="px-4 py-3 font-semibold">Visibility</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Updated</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        @php($statusClass = $package->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($package->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $package->title }}</p>
                                <p class="text-xs text-slate-500 line-clamp-1">{{ $package->description ?: 'No description provided.' }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $package->agencyProfile?->agency_name ?? 'Unknown' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $package->visibility_status === 'published' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($package->visibility_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($package->moderation_status) }}</span></td>
                            <td class="px-4 py-3 text-slate-600">{{ $package->updated_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3"><a href="{{ route('admin.moderation.packages.show', $package) }}" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No packages found for this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing {{ $packages->count() }} of {{ $packages->total() }} submissions</span>
                {{ $packages->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
