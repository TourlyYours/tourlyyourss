<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div>
            <h1 class="ty-page-title !text-xl md:!text-2xl">Reports & Logs</h1>
            <p class="ty-page-subtitle !text-xs md:!text-sm">Audit trail for moderation, verification, and user management actions.</p>
        </div>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900">{{ $summary['actions'] }}</p><p class="text-sm text-slate-500">Total Actions Logged</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900">{{ $summary['approvals'] }}</p><p class="text-sm text-slate-500">Approvals</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900">{{ $summary['rejections'] }}</p><p class="text-sm text-slate-500">Rejections</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900">{{ $summary['suspensions'] }}</p><p class="text-sm text-slate-500">User Suspensions</p></article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 p-4">
                <form method="GET" action="{{ route('admin.reports-logs') }}" class="flex flex-wrap gap-2">
                    <input name="q" value="{{ $q }}" class="ty-input max-w-xs" placeholder="Search submissions">
                    <select name="status" class="ty-input max-w-[160px]">
                        <option value="all" @selected($status === 'all')>All Status</option>
                        <option value="approved" @selected($status === 'approved')>Approved</option>
                        <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                        <option value="pending" @selected($status === 'pending')>Pending</option>
                    </select>
                    <button class="ty-btn-secondary">Apply</button>
                </form>
            </div>
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Category</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                        <th class="px-4 py-3 font-semibold">Subject</th>
                        <th class="px-4 py-3 font-semibold">Performed By</th>
                        <th class="px-4 py-3 font-semibold">Target User</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php($actionClass = str_contains(strtolower($log['action']), 'approved') ? 'bg-emerald-50 text-emerald-700' : (str_contains(strtolower($log['action']), 'rejected') ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{{ $log['category'] }}</span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $actionClass }}">{{ $log['action'] }}</span></td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $log['subject'] }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log['performed_by'] }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log['target_user'] }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log['at']->format('M d, Y h:i A') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $log['notes'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No logs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                @if ($logs->total() > 0)
                    <span>Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} results</span>
                @else
                    <span>Showing 0 results</span>
                @endif
                {{ $logs->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
