<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">Agency Verification</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review and verify partner travel agencies.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                {{ $stats['pending'] }} pending review
            </span>
        </div>

        <form method="GET" action="{{ route('admin.agency-verification') }}" class="flex flex-wrap gap-2">
            <input name="q" value="{{ $q }}" class="ty-input max-w-sm" placeholder="Search submissions...">
            <select name="status" class="ty-input max-w-[170px]">
                @foreach (['all', 'pending', 'approved', 'rejected'] as $filter)
                    <option value="{{ $filter }}" @selected($status === $filter)>{{ ucfirst($filter) }}</option>
                @endforeach
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Agency</th>
                        <th class="px-4 py-3 font-semibold">Contact</th>
                        <th class="px-4 py-3 font-semibold">Location</th>
                        <th class="px-4 py-3 font-semibold">Packages</th>
                        <th class="px-4 py-3 font-semibold">Submitted</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agencies as $agency)
                        @php($badgeClass = $agency->verification_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($agency->verification_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $agency->agency_name }}</p>
                                <p class="text-xs text-slate-500">{{ $agency->website ?: 'www.'.$agency->slug.'.com.ph' }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $agency->user?->email }}<br>{{ $agency->phone ?: '+63 9XX XXX XXXX' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $agency->province ?: 'CALABARZON' }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $agency->packages_count }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ optional($agency->verification_submitted_at ?? $agency->created_at)->format('M d, Y') }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($agency->verification_status) }}</span></td>
                            <td class="px-4 py-3"><a href="{{ route('admin.agency-verification.show', $agency) }}" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No agency requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing {{ $agencies->count() }} of {{ $agencies->total() }} submissions</span>
                {{ $agencies->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
