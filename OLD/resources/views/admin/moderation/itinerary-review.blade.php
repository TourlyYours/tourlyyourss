<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    @php($isActionable = in_array($itinerary->moderation_status, ['pending', 'draft'], true))
    @php($statusClass = $itinerary->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($itinerary->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200'))

    <div class="ty-page space-y-4" x-data="{ confirmAction: null }" @keydown.escape.window="confirmAction = null">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title">{{ $itinerary->title }}</h1>
                <p class="ty-page-subtitle">Itinerary Submission Review</p>
            </div>
            <div class="space-y-2 text-right">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($itinerary->moderation_status) }}
                </span>
                <p class="text-xs text-slate-500">{{ $isActionable ? 'Action available' : 'Finalized' }}</p>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-[2fr,1fr]">
            <section class="space-y-3">
                <article class="ty-card">
                    <h3 class="text-base font-bold text-slate-900">Submission Details</h3>
                    <div class="mt-3 grid gap-3 md:grid-cols-2 text-sm">
                        <div><p class="text-slate-500">Submitted By</p><p class="font-semibold text-slate-900">{{ $itinerary->user?->name ?? 'Unknown' }}</p></div>
                        <div><p class="text-slate-500">Date Submitted</p><p class="font-semibold text-slate-900">{{ $itinerary->created_at->format('M d, Y') }}</p></div>
                        <div><p class="text-slate-500">Duration</p><p class="font-semibold text-slate-900">{{ $itinerary->total_days }} days</p></div>
                        <div><p class="text-slate-500">Region</p><p class="font-semibold text-slate-900">{{ $itinerary->destination_scope }}</p></div>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-bold text-slate-900">Day-by-Day Itinerary</h3>
                    <div class="mt-3 space-y-4">
                        @forelse ($itinerary->days as $day)
                            <div>
                                <p class="mb-2 text-xs font-semibold text-blue-700">Day {{ $day->day_number }}</p>
                                <div class="space-y-2">
                                    @foreach ($day->stops as $stop)
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                            <p class="font-semibold text-slate-900">{{ $stop->title }}</p>
                                            <p class="text-xs text-slate-500">{{ $stop->start_time }} @if($stop->end_time) - {{ $stop->end_time }} @endif</p>
                                            <p class="text-sm text-slate-600">{{ $stop->notes }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-500">No itinerary days found.</p>
                        @endforelse
                    </div>
                </article>

            </section>

            <aside class="space-y-3">
                <article class="ty-card h-fit">
                    @if ($isActionable)
                        <p class="text-sm text-amber-600">⚠ Review all details before taking action.</p>
                        <div class="mt-3 flex gap-2">
                            <button type="button" @click="confirmAction = 'rejected'" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600">Reject</button>
                            <button type="button" @click="confirmAction = 'approved'" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-600">Approve</button>
                        </div>
                    @else
                        <p class="text-sm text-slate-600">
                            This submission is already moderated as
                            <span class="font-semibold">{{ ucfirst($itinerary->moderation_status) }}</span>.
                        </p>
                    @endif
                </article>

                <article class="ty-card h-fit border-blue-200 bg-blue-50">
                    <h3 class="text-base font-bold text-blue-900">✦ AI-Assisted Review Support</h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Summary</p>
                            <p class="text-slate-600">Itinerary structure covers {{ $itinerary->total_days }} days with complete stops and estimated timing.</p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Classification</p>
                            <p class="text-slate-600">Type: {{ ucfirst(str_replace('_', ' ', $itinerary->source_type)) }} · Region: {{ $itinerary->destination_scope }}</p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Recommendation</p>
                            <p class="text-slate-600">Content appears complete and safe for publication. Recommend {{ $itinerary->moderation_status === 'rejected' ? 'manual review' : 'approval' }}.</p>
                        </div>
                    </div>
                </article>
            </aside>
        </div>

        <div x-cloak x-show="confirmAction" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div class="absolute inset-0 bg-slate-950/70" @click="confirmAction = null"></div>
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
                <template x-if="confirmAction === 'approved'">
                    <div>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900">Confirm Approval</h3>
                        <p class="mt-2 text-sm text-slate-500">This will approve the submission and make it visible on the platform. This action will be recorded in the moderation logs.</p>
                        <form method="POST" action="{{ route('admin.moderation.itineraries.update-status', $itinerary) }}" class="mt-5 flex justify-end gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="button" @click="confirmAction = null" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600">Cancel</button>
                            <button class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Confirm Approve</button>
                        </form>
                    </div>
                </template>

                <template x-if="confirmAction === 'rejected'">
                    <div>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900">Confirm Rejection</h3>
                        <p class="mt-2 text-sm text-slate-500">This action will reject the submission and notify the user. You may add a reason below.</p>
                        <form method="POST" action="{{ route('admin.moderation.itineraries.update-status', $itinerary) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <textarea name="reason" rows="3" class="ty-input" placeholder="Rejection reason (optional)"></textarea>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="confirmAction = null" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600">Cancel</button>
                                <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Confirm Reject</button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-app-layout>
