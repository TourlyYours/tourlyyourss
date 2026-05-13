<x-app-layout>
    <div class="ty-page space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">{{ $package->exists ? 'Edit Package' : 'Create Package' }}</h1>
                <p class="mt-1 text-sm text-slate-500 md:text-base">Manage package details used for traveler recommendation matching.</p>
            </div>
            <a href="{{ route('agency.packages.index') }}" class="ty-btn-secondary">Back to Packages</a>
        </div>

        <form method="POST" action="{{ $formAction }}" class="ty-card space-y-6">
            @csrf
            @if ($formMethod !== 'POST')
                @method($formMethod)
            @endif

            <section class="space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Package Basics</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="title" class="mb-1 block text-sm font-semibold text-slate-700">Package title</label>
                        <input id="title" name="title" class="ty-input" value="{{ old('title', $package->title) }}" required>
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div>
                        <label for="package_type" class="mb-1 block text-sm font-semibold text-slate-700">Package type</label>
                        <input id="package_type" name="package_type" class="ty-input" value="{{ old('package_type', $package->package_type) }}">
                        <x-input-error :messages="$errors->get('package_type')" class="mt-2" />
                    </div>
                    <div>
                        <label for="duration_days" class="mb-1 block text-sm font-semibold text-slate-700">Duration (days)</label>
                        <input id="duration_days" name="duration_days" type="number" min="1" class="ty-input" value="{{ old('duration_days', $package->duration_days) }}">
                        <x-input-error :messages="$errors->get('duration_days')" class="mt-2" />
                    </div>
                    <div>
                        <label for="visibility_status" class="mb-1 block text-sm font-semibold text-slate-700">Visibility</label>
                        <select id="visibility_status" name="visibility_status" class="ty-input">
                            <option value="draft" @selected(old('visibility_status', $package->visibility_status ?: 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('visibility_status', $package->visibility_status) === 'published')>Published</option>
                        </select>
                        <x-input-error :messages="$errors->get('visibility_status')" class="mt-2" />
                    </div>
                </div>
            </section>

            <section class="space-y-4 border-t border-slate-200 pt-5">
                <h2 class="text-lg font-bold text-slate-900">Pricing and Description</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="price_from" class="mb-1 block text-sm font-semibold text-slate-700">Price from</label>
                        <input id="price_from" name="price_from" type="number" min="0" class="ty-input" value="{{ old('price_from', $package->price_from) }}">
                        <x-input-error :messages="$errors->get('price_from')" class="mt-2" />
                    </div>
                    <div>
                        <label for="price_to" class="mb-1 block text-sm font-semibold text-slate-700">Price to</label>
                        <input id="price_to" name="price_to" type="number" min="0" class="ty-input" value="{{ old('price_to', $package->price_to) }}">
                        <x-input-error :messages="$errors->get('price_to')" class="mt-2" />
                    </div>
                </div>
                <div>
                    <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea id="description" name="description" rows="4" class="ty-input">{{ old('description', $package->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
            </section>

            <section class="space-y-4 border-t border-slate-200 pt-5">
                <h2 class="text-lg font-bold text-slate-900">Coverage and Matching Tags</h2>
                <div>
                    <label for="destination_coverage" class="mb-1 block text-sm font-semibold text-slate-700">Destination coverage</label>
                    <input id="destination_coverage" name="destination_coverage" class="ty-input" value="{{ old('destination_coverage', collect($package->destination_coverage ?? [])->implode(', ')) }}">
                    <p class="mt-1 text-xs text-slate-500">Comma-separated, for example: Batangas, Tagaytay, Rizal.</p>
                    <x-input-error :messages="$errors->get('destination_coverage')" class="mt-2" />
                </div>
                <div>
                    <label for="feature_tags" class="mb-1 block text-sm font-semibold text-slate-700">Feature tags</label>
                    <input id="feature_tags" name="feature_tags" class="ty-input" value="{{ old('feature_tags', collect($package->feature_tags ?? [])->implode(', ')) }}">
                    <p class="mt-1 text-xs text-slate-500">Comma-separated tags used for recommendation matching.</p>
                    <x-input-error :messages="$errors->get('feature_tags')" class="mt-2" />
                </div>
                <div>
                    <label for="contact_link" class="mb-1 block text-sm font-semibold text-slate-700">Verified contact link</label>
                    <input id="contact_link" name="contact_link" class="ty-input" value="{{ old('contact_link', $package->contact_link) }}">
                    <x-input-error :messages="$errors->get('contact_link')" class="mt-2" />
                </div>
            </section>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                <a href="{{ route('agency.packages.index') }}" class="ty-btn-secondary">Cancel</a>
                <button type="submit" class="ty-btn-primary">Save package</button>
            </div>
        </form>
    </div>
</x-app-layout>
