<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $firstName = explode(' ', auth()->user()->name)[0];
        $travelStyle = data_get($profile?->questionnaire_answers ?? [], 'travel_style');
        $travelStyleLabel = $travelStyle ? ucwords(str_replace('_', ' ', (string) $travelStyle)) : 'Balanced';
        $interests = collect($profile?->activity_preferences ?? [])->filter()->map(fn ($item) => ucwords(str_replace('_', ' ', (string) $item)))->values();

        $interestOptions = ['Adventure', 'Hiking', 'Beaches and Islands', 'Culture and Heritage', 'Food and Dining', 'Relaxation and Spa', 'Eco and Nature'];

        $reference = $referenceItinerary ?? null;
        $referenceSummary = trim((string) ($reference?->summary ?? '')) !== ''
            ? $reference->summary
            : 'This community itinerary will be used as a planning reference for your AI-generated route.';
        $destinationDefault = old('destination_scope', $reference?->destination_scope ?? 'Batangas');
        $durationDefault = old('total_days', $reference?->total_days ?? 3);
        $budgetMinDefault = old('budget_min', $reference?->budget_min);
        $budgetMaxDefault = old('budget_max', $reference?->budget_max);
    ?>

    <div class="ty-page max-w-none space-y-4">
        <section class="space-y-1">
            <h1 class="text-xl font-bold text-slate-900 md:text-[1.75rem]">AI Itinerary Generator</h1>
            <p class="text-sm text-slate-600">Fill in your trip details and let TourlyYours build a personalized itinerary based on your travel profile.</p>
        </section>

        <?php if($reference): ?>
            <section class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-800">
                            <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide text-emerald-700">Community Reference</span>
                            Using shared itinerary as baseline
                        </p>
                        <p class="mt-1 text-base font-bold text-slate-900"><?php echo e($reference->title); ?></p>
                        <p class="mt-0.5 text-sm text-slate-600">
                            <?php echo e($reference->destination_scope ?: 'CALABARZON'); ?> • <?php echo e((int) ($reference->total_days ?? 0) > 0 ? $reference->total_days.' days' : 'Flexible days'); ?>

                            <?php if(($reference->budget_min ?? 0) || ($reference->budget_max ?? 0)): ?>
                                • Est. ₱<?php echo e(number_format((int) ($reference->budget_min ?? 0))); ?>–<?php echo e(number_format((int) (($reference->budget_max ?? 0) ?: ($reference->budget_min ?? 0)))); ?>

                            <?php endif; ?>
                        </p>
                    </div>
                    <a href="<?php echo e(route('traveler.community-itineraries.show', $reference)); ?>" class="text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">View Source →</a>
                </div>
                <p class="mt-2 text-sm leading-6 text-slate-700"><?php echo e($referenceSummary); ?></p>
            </section>
        <?php endif; ?>

        <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_460px]">
            <form id="itinerary-form" method="POST" action="<?php echo e(route('traveler.itineraries.store')); ?>" class="ty-card !px-4 !pb-4 !pt-3 space-y-3.5">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="reference_itinerary_id" value="<?php echo e(old('reference_itinerary_id', $reference?->id)); ?>">

                <section class="space-y-3">
                    <h2 class="text-2xl font-bold text-slate-900">Trip Details</h2>

                    <div class="grid gap-3 md:grid-cols-[minmax(0,1fr)_170px_170px]">
                        <div>
                            <label for="destination_scope" class="mb-1.5 block text-sm font-semibold text-slate-800">Destination / Region</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                    <circle cx="12" cy="11" r="2.5"></circle>
                                </svg>
                                <input id="destination_scope" name="destination_scope" list="destination_scope_options" class="ty-input !py-2.5 pl-11 text-sm" value="<?php echo e($destinationDefault); ?>" required>
                            </div>
                            <datalist id="destination_scope_options">
                                <?php $__currentLoopData = ($scopeOptions ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option); ?>"></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </datalist>
                            <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('destination_scope'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('destination_scope')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                        </div>

                        <div>
                            <label for="travelers_display" class="mb-1.5 block text-sm font-semibold text-slate-800">Travelers</label>
                            <input id="travelers_display" type="number" min="1" max="20" class="ty-input !py-2.5 text-sm" value="<?php echo e(old('travelers_display', 2)); ?>">
                        </div>
                        <div>
                            <label for="total_days" class="mb-1.5 block text-sm font-semibold text-slate-800">Duration (days)</label>
                            <input id="total_days" name="total_days" type="number" min="1" max="14" class="ty-input !py-2.5 text-sm" value="<?php echo e($durationDefault); ?>" required>
                            <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('total_days'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('total_days')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                        </div>
                    </div>

                    <div class="grid gap-3 md:grid-cols-[170px]">
                        <div>
                            <label for="trip_start_date" class="mb-1.5 block text-sm font-semibold text-slate-800">Start Date</label>
                            <input id="trip_start_date" name="trip_start_date" type="date" class="ty-input !py-2.5 text-sm" value="<?php echo e(old('trip_start_date')); ?>">
                            <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('trip_start_date'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('trip_start_date')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                        </div>
                    </div>
                </section>

            <section class="space-y-3 border-t border-slate-200 pt-3">
                <h3 class="flex items-center gap-2 text-base font-bold text-slate-900">
                    <svg class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="6" width="18" height="12" rx="2"></rect>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                    Preferred Budget
                </h3>

                <p class="text-sm text-slate-500">Enter your preferred budget range per person for this trip.</p>

                <div class="grid gap-3 md:grid-cols-[170px_170px]">
                    <div>
                        <label for="budget_min" class="mb-1.5 block text-sm font-semibold text-slate-800">Budget Min (PHP)</label>
                        <input id="budget_min" name="budget_min" type="number" min="0" step="100" class="ty-input !py-2.5 text-sm" value="<?php echo e($budgetMinDefault); ?>" placeholder="1000">
                    </div>
                    <div>
                        <label for="budget_max" class="mb-1.5 block text-sm font-semibold text-slate-800">Budget Max (PHP)</label>
                        <input id="budget_max" name="budget_max" type="number" min="0" step="100" class="ty-input !py-2.5 text-sm" value="<?php echo e($budgetMaxDefault); ?>" placeholder="5000">
                    </div>
                </div>

                <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('budget_min'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('budget_min')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('budget_max'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('budget_max')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
            </section>

            <section class="space-y-3 border-t border-slate-200 pt-3">
                <h3 class="flex items-center gap-2 text-base font-bold text-slate-900">
                    <svg class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0l-7.2-7.2a2 2 0 0 1 0-2.8l7.2-7.2a2 2 0 0 1 2.8 0l7.2 7.2a2 2 0 0 1 0 2.8Z"></path>
                        <circle cx="8.5" cy="8.5" r="1"></circle>
                    </svg>
                    Travel Interests for This Trip
                </h3>

                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = $interestOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="cursor-pointer">
                            <input type="checkbox" class="peer sr-only" data-preference-tag="<?php echo e($tag); ?>">
                            <span class="inline-flex items-center rounded-full border border-slate-300 px-3 py-1 text-sm font-medium text-slate-600 transition peer-checked:border-[#2452C8] peer-checked:bg-[#2452C8] peer-checked:text-white">
                                <?php echo e($tag); ?>

                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div>
                    <label for="preferences" class="mb-1.5 block text-sm font-semibold text-slate-800">Additional Notes (optional)</label>
                    <textarea id="preferences" name="preferences" rows="2" class="ty-input !py-2.5 text-sm" placeholder="Include a waterfall stop and a local food experience."><?php echo e(old('preferences')); ?></textarea>
                    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('preferences'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('preferences')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                </div>
            </section>

                <input type="hidden" name="title" id="title" value="<?php echo e(old('title', 'My CALABARZON Trip')); ?>">
                <input type="hidden" name="trip_end_date" value="<?php echo e(old('trip_end_date')); ?>">

                <section class="space-y-2.5 border-t border-slate-200 pt-3">
                    <div class="rounded-2xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm text-amber-700">
                        Budget estimates are approximate guidance based on typical travel costs in CALABARZON. Actual costs may vary.
                    </div>

                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#2452C8] px-5 py-2.5 text-base font-semibold text-white transition hover:bg-[#1E43A6]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 3v5"></path>
                            <path d="M12 16v5"></path>
                            <path d="M4.2 6.2 7.7 9.7"></path>
                            <path d="m16.3 14.3 3.5 3.5"></path>
                            <path d="M3 12h5"></path>
                            <path d="M16 12h5"></path>
                            <path d="m4.2 17.8 3.5-3.5"></path>
                            <path d="m16.3 9.7 3.5-3.5"></path>
                        </svg>
                        Generate My Itinerary
                    </button>
                </section>
            </form>

            <aside class="space-y-3 xl:sticky xl:top-24 xl:self-start">
                <article class="ty-card h-fit border-blue-200 bg-blue-50 !p-4">
                    <h3 class="text-lg font-bold leading-tight text-blue-900">Generating based on your profile</h3>
                    <p class="mt-2 text-[15px] leading-7 text-slate-600">
                        Your travel style <span class="font-semibold text-slate-700"><?php echo e($travelStyleLabel); ?></span>
                        <?php if($interests->isNotEmpty()): ?>
                            and interests <span class="font-semibold text-slate-700"><?php echo e($interests->take(2)->join(' and ')); ?></span>
                        <?php endif; ?>
                        will be used to personalize your itinerary.
                    </p>
                </article>

                <article class="ty-card h-fit !p-4">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">What You’ll Get</h3>
                    <ul class="mt-2 space-y-2 text-[15px] leading-7 text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-5 w-5 rounded-full bg-blue-100 text-center text-xs font-bold leading-5 text-blue-700">1</span>
                            Day-by-day stops arranged by your destination and duration.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-5 w-5 rounded-full bg-blue-100 text-center text-xs font-bold leading-5 text-blue-700">2</span>
                            Budget-aware suggestions based on your preferred min/max.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-5 w-5 rounded-full bg-blue-100 text-center text-xs font-bold leading-5 text-blue-700">3</span>
                            Editable plan you can refine after generation.
                        </li>
                    </ul>
                </article>

                <article class="ty-card h-fit !p-4 border-amber-200 bg-amber-50">
                    <h3 class="text-lg font-bold leading-tight text-amber-900">Quick Planning Tips</h3>
                    <ul class="mt-2 space-y-1.5 text-[15px] leading-7 text-amber-800">
                        <li>Use specific places for more accurate recommendations.</li>
                        <li>For weekend trips, `2-3` days usually gives better results.</li>
                        <li>Add notes like pace, food preferences, and mobility needs.</li>
                    </ul>
                </article>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('itinerary-form');
            const preferencesInput = document.getElementById('preferences');
            const titleInput = document.getElementById('title');
            const destinationInput = document.getElementById('destination_scope');

            if (destinationInput && titleInput && !titleInput.value.trim()) {
                titleInput.value = `My ${destinationInput.value || 'CALABARZON'} Trip`;
            }

            if (destinationInput && titleInput) {
                destinationInput.addEventListener('blur', () => {
                    if (!titleInput.value.trim() || titleInput.value.includes('CALABARZON') || titleInput.value.startsWith('My ')) {
                        titleInput.value = `My ${destinationInput.value || 'CALABARZON'} Trip`;
                    }
                });
            }

            if (!form || !preferencesInput) {
                return;
            }

            form.addEventListener('submit', () => {
                const selectedTags = Array.from(document.querySelectorAll('[data-preference-tag]:checked'))
                    .map((input) => input.getAttribute('data-preference-tag'))
                    .filter(Boolean);

                if (selectedTags.length === 0) {
                    return;
                }

                const selectedText = 'Selected interests: ' + selectedTags.join(', ');
                const currentValue = preferencesInput.value.trim();

                if (currentValue.includes(selectedText)) {
                    return;
                }

                preferencesInput.value = currentValue
                    ? currentValue + '\n' + selectedText
                    : selectedText;
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/itineraries/create.blade.php ENDPATH**/ ?>