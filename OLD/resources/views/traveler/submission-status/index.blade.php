<x-app-layout>
    @php
        $pendingCount = $items->where('status', 'pending')->count();
        $approvedCount = $items->where('status', 'approved')->count();
        $rejectedCount = $items->where('status', 'rejected')->count();
    @endphp

    <div class="ty-page space-y-4">
        <section class="space-y-0.5">
            <h1 class="text-xl font-bold text-slate-900 md:text-[1.75rem]">Submission Status</h1>
            <p class="text-sm text-slate-600">Track your submitted destinations and itineraries in one place.</p>
        </section>

        <section class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_360px] xl:grid-cols-[minmax(0,1fr)_420px]">
            <div class="space-y-3.5">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-2.5">
                    <p class="text-sm leading-6 text-slate-700">
                        Status updates reflect moderation review results. Approved submissions become available across the platform.
                    </p>
                </article>

                <div class="flex flex-wrap gap-2">
                    @foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                        <a href="{{ route('traveler.submission-status.index', ['status' => $key]) }}" class="ty-chip {{ $selectedStatus === $key ? 'ty-chip-active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="space-y-3">
                    @forelse ($items as $item)
                        @php
                            $badgeClass = match ($item['status']) {
                                'approved' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <article class="rounded-2xl border border-slate-200 bg-white p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-base font-medium text-slate-900">{{ $item['title'] }}</h3>
                                    <p class="mt-0.5 text-sm text-slate-500">{{ $item['subtitle'] }} · Submitted {{ $item['submitted_at']->format('M d, Y') }}</p>
                                </div>
                                <span class="inline-flex shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($item['status']) }}</span>
                            </div>
                            @if ($item['message'])
                                <p class="mt-2 text-sm text-[#2452C8]">{{ $item['message'] }}</p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                            No submissions available yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <aside class="w-full space-y-3.5 xl:sticky xl:top-5 xl:self-start">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-3">
                    <h3 class="text-lg font-bold leading-tight text-blue-800">Submission Summary</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Quick overview of your latest moderation results.</p>
                    <div class="mt-3 rounded-xl bg-white p-3">
                        <p class="text-sm font-semibold text-slate-600">Current Counts</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li>{{ $pendingCount }} pending</li>
                            <li>{{ $approvedCount }} approved</li>
                            <li>{{ $rejectedCount }} rejected</li>
                        </ul>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-3">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">What To Do Next</h3>
                    <div class="mt-2 space-y-2">
                        <a href="{{ route('traveler.destinations.index') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Submit New Destination
                        </a>
                        <a href="{{ route('traveler.itineraries.create') }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Generate New Itinerary
                        </a>
                    </div>
                </article>
            </aside>
        </section>
    </div>
</x-app-layout>

