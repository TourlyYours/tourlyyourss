<x-app-layout>
    <div class="ty-page space-y-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">Agency Profile</h1>
            <p class="mt-1 text-sm text-slate-500 md:text-base">Public-facing information for travelers</p>
        </div>

        <div class="rounded-2xl border px-4 py-3 text-sm font-semibold {{ $agency?->verification_status === 'approved' ? 'border-[#155DFC]/30 bg-[#155DFC]/10 text-[#155DFC]' : 'border-[#155DFC]/30 bg-[#155DFC]/10 text-[#155DFC]' }}">
            {{ $agency?->verification_status === 'approved' ? 'Verified Agency - Your agency is verified and visible to travelers' : 'Verification Pending - Your agency profile is under review' }}
        </div>

        <section class="ty-card">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="grid h-16 w-16 place-items-center rounded-full bg-[#155DFC] text-2xl font-bold text-white">
                        {{ strtoupper(substr($agency?->agency_name ?? 'A', 0, 1)) }}{{ strtoupper(substr(explode(' ', $agency?->agency_name ?? 'A')[1] ?? '', 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">{{ $agency?->agency_name }}</h2>
                        <p class="text-sm text-slate-500">{{ auth()->user()->email }}</p>
                        <p class="text-sm text-slate-500">Member since {{ auth()->user()->created_at->format('Y') }}</p>
                    </div>
                </div>
                <a href="{{ route('agency.profile', ['edit' => 1]) }}" class="ty-btn-secondary">✎ Edit</a>
            </div>
            <p class="mt-4 text-sm text-slate-600">{{ $agency?->description ?: 'Add your agency overview and specialties.' }}</p>
            <p class="mt-2 text-sm text-slate-500">📍 {{ $agency?->province ?: 'Batangas' }}, Philippines</p>
        </section>

        <section class="ty-card">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900">Contact Links</h3>
                <a href="{{ route('agency.profile', ['edit' => 1]) }}" class="ty-btn-secondary">✎ Edit</a>
            </div>
            <div class="space-y-2">
                @foreach ([
                    $agency?->facebook_url,
                    $agency?->instagram_url,
                    $agency?->phone,
                    auth()->user()->email,
                ] as $contact)
                    @continue(blank($contact))
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-sm font-semibold text-slate-700">{{ $contact }}</p>
                        <span class="text-slate-400">↗</span>
                    </div>
                @endforeach
            </div>
        </section>

        @if ($isEditing)
            <section class="ty-card">
                <h3 class="text-lg font-bold text-slate-900">Edit Agency Profile</h3>
                <form method="POST" action="{{ route('agency.profile.update') }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Agency Name</label>
                        <input name="agency_name" class="ty-input" value="{{ old('agency_name', $agency?->agency_name) }}" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                        <textarea name="description" rows="3" class="ty-input">{{ old('description', $agency?->description) }}</textarea>
                    </div>
                    <div class="grid gap-3 md:grid-cols-2">
                        <input name="province" class="ty-input" value="{{ old('province', $agency?->province) }}" placeholder="Province">
                        <input name="phone" class="ty-input" value="{{ old('phone', $agency?->phone) }}" placeholder="Phone">
                        <input name="facebook_url" class="ty-input" value="{{ old('facebook_url', $agency?->facebook_url) }}" placeholder="Facebook URL">
                        <input name="instagram_url" class="ty-input" value="{{ old('instagram_url', $agency?->instagram_url) }}" placeholder="Instagram URL">
                        <input name="contact_link" class="ty-input md:col-span-2" value="{{ old('contact_link', $agency?->contact_link) }}" placeholder="Primary Contact URL">
                        <input name="website" class="ty-input md:col-span-2" value="{{ old('website', $agency?->website) }}" placeholder="Website URL">
                    </div>
                    <button class="ty-btn-primary">Save changes</button>
                </form>
            </section>
        @endif
    </div>
</x-app-layout>


