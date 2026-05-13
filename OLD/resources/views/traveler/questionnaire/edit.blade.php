<x-app-layout>
    <div class="ty-page space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title">Traveler Questionnaire</h1>
                <p class="ty-page-subtitle">Complete your travel style and interests so itinerary generation and agency matching stay relevant.</p>
            </div>
            <span class="rounded-full bg-[#155DFC]/10 px-3 py-1.5 text-sm font-semibold text-[#155DFC]">
                2-step profile setup
            </span>
        </div>

        <form method="POST" action="{{ route('traveler.questionnaire.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="ty-card space-y-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#155DFC]">Step 1 of 2</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">Travel style</h2>
                    <p class="text-sm text-slate-500">Choose the style that best describes how you usually plan trips.</p>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    @foreach ($travelStyles as $value => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:border-[#155DFC]/35 hover:bg-[#155DFC]/10">
                            <input type="radio" name="travel_style" value="{{ $value }}" class="h-4 w-4 border-slate-300 text-[#155DFC] focus:ring-[#155DFC]" @checked(old('travel_style', data_get($profile?->questionnaire_answers ?? [], 'travel_style')) === $value)>
                            <span class="font-medium text-slate-900">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('travel_style')" class="mt-2" />
            </section>

            <section class="ty-card space-y-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#155DFC]">Step 2 of 2</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">Travel interests</h2>
                    <p class="text-sm text-slate-500">Select one or more interests used for itinerary personalization and agency matching.</p>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    @php($selectedInterests = old('interests', $profile?->activity_preferences ?? []))
                    @foreach ($interests as $value => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:border-[#155DFC]/35 hover:bg-[#155DFC]/10">
                            <input type="checkbox" name="interests[]" value="{{ $value }}" class="h-4 w-4 rounded border-slate-300 text-[#155DFC] focus:ring-[#155DFC]" @checked(in_array($value, $selectedInterests, true))>
                            <span class="font-medium text-slate-900">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('interests')" class="mt-2" />
            </section>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('traveler.dashboard') }}" class="ty-btn-secondary">Cancel</a>
                <button type="submit" class="ty-btn-primary">Continue to Dashboard</button>
            </div>
        </form>
    </div>
</x-app-layout>


