<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    @php($isActionable = $package->moderation_status === 'pending')
    @php($statusClass = $package->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($package->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200'))

    <div class="ty-page space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title">{{ $package->title }}</h1>
                <p class="ty-page-subtitle">Agency Package Review</p>
            </div>
            <div class="space-y-2 text-right">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($package->moderation_status) }}
                </span>
                <p class="text-xs text-slate-500">{{ $isActionable ? 'Action available' : 'Finalized' }}</p>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-[2fr,1fr]">
            <section class="space-y-3">
                <article class="ty-card">
                    <h3 class="text-lg font-bold text-slate-900">Submission Details</h3>
                    <div class="mt-3 grid gap-3 text-sm md:grid-cols-2">
                        <div><p class="text-slate-500">Agency</p><p class="font-semibold text-slate-900">{{ $package->agencyProfile?->agency_name ?? 'Unknown' }}</p></div>
                        <div><p class="text-slate-500">Owner</p><p class="font-semibold text-slate-900">{{ $package->agencyProfile?->user?->email ?? 'Unknown' }}</p></div>
                        <div><p class="text-slate-500">Moderation status</p><p class="font-semibold text-slate-900">{{ ucfirst($package->moderation_status) }}</p></div>
                        <div><p class="text-slate-500">Visibility</p><p class="font-semibold text-slate-900">{{ ucfirst($package->visibility_status) }}</p></div>
                        <div><p class="text-slate-500">Type</p><p class="font-semibold text-slate-900">{{ $package->package_type ?: 'N/A' }}</p></div>
                        <div><p class="text-slate-500">Duration</p><p class="font-semibold text-slate-900">{{ $package->duration_days ?: 'N/A' }} day(s)</p></div>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="text-lg font-bold text-slate-900">Description</h3>
                    <p class="mt-2 text-slate-600">{{ $package->description ?: 'No description provided.' }}</p>
                </article>

                <article class="ty-card">
                    <h3 class="text-lg font-bold text-slate-900">Package Metadata</h3>
                    <div class="mt-3 space-y-2 text-sm text-slate-700">
                        <p>Price Range: PHP {{ $package->price_from ?? 'N/A' }} - {{ $package->price_to ?? 'N/A' }}</p>
                        <p>Destination Coverage: {{ collect($package->destination_coverage ?? [])->implode(', ') ?: 'N/A' }}</p>
                        <p>Feature Tags: {{ collect($package->feature_tags ?? [])->implode(', ') ?: 'N/A' }}</p>
                        <p>Contact Link: {{ $package->contact_link ?: 'N/A' }}</p>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="text-lg font-bold text-slate-900">Change History</h3>
                    <div class="mt-3 space-y-2">
                        @forelse ($package->historyEntries as $entry)
                            <div class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                <p class="font-semibold text-slate-900">{{ ucfirst(str_replace('_', ' ', $entry->event_type)) }}</p>
                                <p class="text-slate-500">{{ $entry->actor?->email ?? 'System' }} · {{ $entry->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No recorded changes yet.</p>
                        @endforelse
                    </div>
                </article>
            </section>

            <aside class="ty-card h-fit space-y-3">
                <h3 class="text-lg font-bold text-slate-900">Moderation Decision</h3>
                @if ($isActionable)
                    <p class="text-sm text-slate-500">Choose a final status for this package submission.</p>

                    <form method="POST" action="{{ route('admin.moderation.packages.update-status', $package) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button class="w-full rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">Approve</button>
                    </form>

                    <form method="POST" action="{{ route('admin.moderation.packages.update-status', $package) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700">Reject</button>
                    </form>
                @else
                    <p class="text-sm text-slate-600">
                        This package is already moderated as
                        <span class="font-semibold">{{ ucfirst($package->moderation_status) }}</span>.
                    </p>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
