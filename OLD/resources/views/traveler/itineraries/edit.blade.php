<x-app-layout>
    <div class="ty-page space-y-6">
        <div class="ty-card flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="ty-page-title">Edit Itinerary</h1>
                <p class="ty-page-subtitle">Update trip details and destination scope for better recommendations.</p>
            </div>
            <a href="{{ route('traveler.itineraries.show', $itinerary) }}" class="ty-btn-secondary">Back to itinerary</a>
        </div>

        <form method="POST" action="{{ route('traveler.itineraries.update', $itinerary) }}" class="ty-card space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Itinerary title</label>
                    <input id="title" name="title" class="ty-input" value="{{ old('title', $itinerary->title) }}" required>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                <div>
                    <label for="travel_pace" class="mb-2 block text-sm font-semibold text-slate-700">Travel pace</label>
                    <select id="travel_pace" name="travel_pace" class="ty-input">
                        @php($pace = old('travel_pace', $itinerary->travel_pace))
                        <option value="">Keep current</option>
                        <option value="relaxed" @selected($pace === 'relaxed')>Relaxed</option>
                        <option value="balanced" @selected($pace === 'balanced')>Balanced</option>
                        <option value="fast" @selected($pace === 'fast')>Fast</option>
                    </select>
                    <x-input-error :messages="$errors->get('travel_pace')" class="mt-2" />
                </div>
            </div>

            <div>
                <label for="destination_scope" class="mb-2 block text-sm font-semibold text-slate-700">Target destination(s)</label>
                <input id="destination_scope" name="destination_scope" list="destination_scope_options" class="ty-input" value="{{ old('destination_scope', $itinerary->destination_scope) }}" required>
                <datalist id="destination_scope_options">
                    @foreach (($scopeOptions ?? collect()) as $option)
                        <option value="{{ $option }}"></option>
                    @endforeach
                </datalist>
                <p class="mt-2 text-xs text-slate-500">Use comma-separated locations. Close typos are auto-corrected.</p>
                <x-input-error :messages="$errors->get('destination_scope')" class="mt-2" />
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="trip_start_date" class="mb-2 block text-sm font-semibold text-slate-700">Start date</label>
                    <input id="trip_start_date" name="trip_start_date" type="date" class="ty-input" value="{{ old('trip_start_date', optional($itinerary->trip_start_date)->format('Y-m-d')) }}">
                    <x-input-error :messages="$errors->get('trip_start_date')" class="mt-2" />
                </div>
                <div>
                    <label for="trip_end_date" class="mb-2 block text-sm font-semibold text-slate-700">End date</label>
                    <input id="trip_end_date" name="trip_end_date" type="date" class="ty-input" value="{{ old('trip_end_date', optional($itinerary->trip_end_date)->format('Y-m-d')) }}">
                    <x-input-error :messages="$errors->get('trip_end_date')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="budget_min" class="mb-2 block text-sm font-semibold text-slate-700">Budget minimum (PHP)</label>
                    <input id="budget_min" name="budget_min" type="number" min="0" class="ty-input" value="{{ old('budget_min', $itinerary->budget_min) }}">
                    <x-input-error :messages="$errors->get('budget_min')" class="mt-2" />
                </div>
                <div>
                    <label for="budget_max" class="mb-2 block text-sm font-semibold text-slate-700">Budget maximum (PHP)</label>
                    <input id="budget_max" name="budget_max" type="number" min="0" class="ty-input" value="{{ old('budget_max', $itinerary->budget_max) }}">
                    <x-input-error :messages="$errors->get('budget_max')" class="mt-2" />
                </div>
            </div>

            <div>
                <label for="preferences" class="mb-2 block text-sm font-semibold text-slate-700">Preferences / notes</label>
                <textarea id="preferences" name="preferences" rows="4" class="ty-input">{{ old('preferences', data_get($itinerary->ai_context, 'preferences')) }}</textarea>
                <x-input-error :messages="$errors->get('preferences')" class="mt-2" />
            </div>

            <div class="border-t border-slate-200 pt-4">
                <button class="ty-btn-primary">Save changes</button>
            </div>
        </form>

        <form method="POST" action="{{ route('traveler.itineraries.destroy', $itinerary) }}" class="ty-card" onsubmit="return confirm('Delete this itinerary? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="ty-btn-secondary border-[#155DFC]/30 text-[#155DFC] hover:border-[#155DFC]/45 hover:bg-[#155DFC]/10">Delete itinerary</button>
        </form>
    </div>
</x-app-layout>


