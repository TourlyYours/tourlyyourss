<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.topbar')
    </x-slot>

    <div class="ty-page space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">User Management</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Manage travelers, agencies, and admin accounts</p>
            </div>
            <form method="GET" action="{{ route('admin.user-management') }}" class="flex gap-2">
                <input name="q" type="hidden" value="{{ $q }}">
                <select name="role" class="ty-input max-w-[140px]">
                    @foreach (['all', 'traveler', 'travel_agency', 'admin'] as $role)
                        <option value="{{ $role }}" @selected($selectedRole === $role)>{{ $role === 'all' ? 'All Roles' : ucwords(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
                <select name="status" class="ty-input max-w-[140px]">
                    @foreach (['all', 'active', 'pending', 'suspended'] as $state)
                        <option value="{{ $state }}" @selected($selectedStatus === $state)>{{ $state === 'all' ? 'All Status' : ucfirst($state) }}</option>
                    @endforeach
                </select>
                <button class="ty-btn-secondary">Apply</button>
            </form>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 p-4">
                <form method="GET" action="{{ route('admin.user-management') }}">
                    <input type="hidden" name="role" value="{{ $selectedRole }}">
                    <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    <input name="q" value="{{ $q }}" class="ty-input max-w-md" placeholder="Search users by name or email...">
                </form>
            </div>
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">User</th>
                        <th class="px-4 py-3 font-semibold">Role</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Registered</th>
                        <th class="px-4 py-3 font-semibold">Activity</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php($statusClass = $user->account_status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($user->account_status === 'suspended' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'))
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{{ ucwords(str_replace('_', ' ', $user->role->value)) }}</span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($user->account_status) }}</span></td>
                            <td class="px-4 py-3 text-slate-600">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $user->isTraveler() ? $user->itineraries_count.' trips' : ($user->isTravelAgency() ? ((int) ($user->agencyProfile?->packages_count ?? 0)).' packages' : 'Admin activity') }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.user-management.update-status', $user) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="account_status" value="{{ $user->account_status === 'suspended' ? 'active' : 'suspended' }}">
                                    <button class="text-sm font-semibold {{ $user->account_status === 'suspended' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $user->account_status === 'suspended' ? 'Activate' : 'Suspend' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users</span>
                {{ $users->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
