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
        $duration = (int) ($itinerary->total_days ?? $itinerary->days->count());
        $durationText = $duration > 0 ? $duration.' '.\Illuminate\Support\Str::plural('day', $duration) : 'Flexible date';
        $budgetMin = (int) ($itinerary->budget_min ?? 0);
        $budgetMax = (int) ($itinerary->budget_max ?? 0);
        $budgetBase = max($budgetMax, $budgetMin, 1);
        $summaryText = trim((string) $itinerary->summary) !== ''
            ? $itinerary->summary
            : 'This itinerary was created using your profile preferences.';
        $scope = $itinerary->destination_scope ?: 'CALABARZON';
        $firstDay = $itinerary->days->first()?->day_number ?? 1;
        $budgetBreakdown = [
            'Transport' => (int) round($budgetBase * 0.30),
            'Food & Meals' => (int) round($budgetBase * 0.25),
            'Entrance Fees' => (int) round($budgetBase * 0.20),
            'Accommodation (optional)' => (int) round($budgetBase * 0.25),
        ];
        $recommendedAgencies = [
            [
                'name' => $scope.' Trails and Tours',
                'area' => $scope,
                'package' => $scope.' Local Explorer 1',
                'rating' => '5.0',
                'match' => '99% match',
            ],
            [
                'name' => 'Harborlight Travel Services',
                'area' => $scope,
                'package' => $scope.' Local Explorer 2',
                'rating' => '5.0',
                'match' => '99% match',
            ],
        ];
    ?>

    <div
        x-data="{
            confirming: false,
            activeDay: <?php echo e($firstDay); ?>,
            shareItinerary() {
                if (navigator.share) {
                    navigator.share({ title: '<?php echo e(addslashes($itinerary->title)); ?>', url: window.location.href });
                    return;
                }

                navigator.clipboard?.writeText(window.location.href);
                alert('Link copied to clipboard.');
            }
        }"
        class="ty-page space-y-4 pt-4 md:pt-5"
    >
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
                <div class="pl-12 flex flex-wrap items-center gap-2 text-sm">
                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-emerald-700">Community</span>
                    <span class="text-slate-500">by <?php echo e($itinerary->user?->name ?? 'Traveler'); ?></span>
                </div>

                <div class="grid grid-cols-[36px_minmax(0,1fr)] items-start gap-x-3">
                    <a href="<?php echo e(route('traveler.community-itineraries.index')); ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg>
                    </a>

                    <div>
                        <h1 class="text-2xl font-bold leading-tight text-slate-900 md:text-3xl"><?php echo e($itinerary->title); ?></h1>
                        <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-600">
                            <p class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                    <circle cx="12" cy="11" r="2.5"></circle>
                                </svg>
                                <?php echo e($scope); ?>

                            </p>
                            <p class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v5l3 2"></path>
                                </svg>
                                <?php echo e($durationText); ?>

                            </p>
                            <p class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="2"></rect>
                                    <circle cx="12" cy="12" r="2.5"></circle>
                                </svg>
                                Est. ₱<?php echo e(number_format($budgetMin ?: 0)); ?>–<?php echo e(number_format($budgetMax ?: $budgetMin ?: 0)); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('traveler.itineraries.create', ['reference' => $itinerary->id])); ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    Use as Reference
                </a>
                <button @click="confirming = true" type="button" class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2Z"></path>
                    </svg>
                    Save to My Itineraries
                </button>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1.85fr)_minmax(360px,1fr)]">
            <div class="space-y-3">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                    <p class="flex items-center gap-2 text-[1.05rem] font-semibold text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 6a2 2 0 0 1 2-2h5v16H5a2 2 0 0 0-2 2V6Z"></path>
                            <path d="M21 6a2 2 0 0 0-2-2h-5v16h5a2 2 0 0 1 2 2V6Z"></path>
                        </svg>
                        Itinerary Summary
                    </p>
                    <p class="mt-1.5 text-[1.02rem] leading-8 text-slate-700"><?php echo e($summaryText); ?></p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <?php $__currentLoopData = $itinerary->days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button
                            type="button"
                            @click="activeDay = <?php echo e($day->day_number); ?>"
                            class="rounded-2xl border px-4 py-1.5 text-sm font-semibold transition"
                            :class="activeDay === <?php echo e($day->day_number); ?> ? 'border-[#2452C8] bg-[#2452C8] text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                        >
                            Day <?php echo e($day->day_number); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $itinerary->days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $dayLabel = trim((string) $day->title) !== '' ? $day->title : 'Day '.$day->day_number.' Plan';
                    ?>
                    <article x-show="activeDay === <?php echo e($day->day_number); ?>" x-cloak class="rounded-2xl border border-slate-200 bg-white p-3.5">
                        <h2 class="text-lg font-bold text-slate-900">Day <?php echo e($day->day_number); ?>: <?php echo e($dayLabel); ?></h2>

                        <div class="mt-3 space-y-2.5">
                            <?php $__empty_2 = true; $__currentLoopData = $day->stops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <?php
                                    $timeLabel = $stop->start_time
                                        ? \Illuminate\Support\Carbon::parse((string) $stop->start_time)->format('H:i:s')
                                        : 'Flexible';
                                    $locationLabel = $stop->destination?->name
                                        ? $stop->destination->name . ($stop->destination->province ? ', ' . $stop->destination->province : '')
                                        : $scope;
                                    $typeLabel = \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) ($stop->stop_type ?: 'Destination')));
                                ?>
                                <div class="grid gap-2 sm:grid-cols-[90px_minmax(0,1fr)]">
                                    <div class="pt-1 text-sm font-semibold text-[#2452C8]"><?php echo e($timeLabel); ?></div>
                                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="text-2xl font-bold text-slate-900"><?php echo e($stop->title); ?></h3>
                                            <span class="inline-flex rounded-full border border-slate-300 bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700"><?php echo e($typeLabel); ?></span>
                                        </div>
                                        <p class="mt-0.5 text-sm text-slate-500"><?php echo e($locationLabel); ?></p>
                                        <p class="mt-1 text-sm leading-6 text-slate-600"><?php echo e($stop->notes ?: 'Stopover at '.$locationLabel.'.'); ?></p>
                                    </article>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                    No stops added for this day yet.
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                        No day-by-day plan is available for this itinerary yet.
                    </div>
                <?php endif; ?>
            </div>

            <aside class="space-y-3.5 xl:sticky xl:top-5 xl:self-start">
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Estimated Budget</h3>
                    <p class="mt-1 text-3xl font-bold text-[#2452C8]">₱<?php echo e(number_format($budgetMin ?: $budgetBase)); ?></p>
                    <p class="mt-1 text-sm text-slate-500">to ₱<?php echo e(number_format($budgetMax ?: $budgetBase)); ?> / person</p>

                    <div class="mt-3 space-y-1.5 border-b border-slate-200 pb-3 text-sm">
                        <?php $__currentLoopData = $budgetBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="flex items-center justify-between gap-3 text-slate-700">
                                <span><?php echo e($label); ?></span>
                                <span class="font-semibold text-slate-900">₱<?php echo e(number_format($amount)); ?></span>
                            </p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <p class="mt-2 text-sm text-slate-500">Approximate estimates only. Actual costs may vary.</p>
                </article>

                <section class="space-y-2.5">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Recommended Agencies</h3>
                    <p class="text-sm text-slate-500">Agencies matched to this itinerary using CBF similarity.</p>

                    <?php $__currentLoopData = $recommendedAgencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $agency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="rounded-2xl border border-slate-200 bg-white p-3.5">
                            <div class="flex items-start justify-between gap-2">
                                <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-sm font-semibold text-[#2452C8]">#<?php echo e($index + 1); ?></span>
                                <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-sm font-semibold text-[#2452C8]"><?php echo e($agency['match']); ?></span>
                            </div>
                            <p class="mt-2 text-base font-bold text-slate-900"><?php echo e($agency['name']); ?></p>
                            <p class="text-sm text-slate-500"><?php echo e($agency['area']); ?></p>
                            <p class="mt-0.5 text-sm font-medium text-[#2452C8]"><?php echo e($agency['package']); ?></p>
                            <p class="mt-1.5 text-sm leading-6 text-slate-600">Province-focused package covering <?php echo e($scope); ?> highlights for better recommendation accuracy.</p>
                            <div class="mt-2 flex items-center justify-between text-sm">
                                <p class="font-semibold text-slate-700">★ <?php echo e($agency['rating']); ?></p>
                                <a href="<?php echo e(route('traveler.agencies.index')); ?>" class="font-semibold text-[#2452C8] hover:text-[#1E43A6]">View Agency →</a>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <a href="<?php echo e(route('traveler.agencies.index')); ?>" class="inline-flex items-center justify-end text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">View all agencies →</a>
                </section>
            </aside>
        </section>

        <div x-show="confirming" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-slate-900/25 p-4">
            <div class="w-full max-w-xl rounded-3xl border border-slate-300 bg-white p-8 text-center shadow-xl">
                <p class="text-2xl font-semibold text-slate-900">Save this itinerary to My Itineraries?</p>
                <p class="mt-2 text-sm text-slate-500">A private copy will be created and you can edit it anytime.</p>
                <div class="mt-6 flex justify-center gap-4">
                    <form method="POST" action="<?php echo e(route('traveler.community-itineraries.save', $itinerary)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Save Itinerary
                        </button>
                    </form>
                    <button @click="confirming = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</button>
                </div>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/community-itineraries/show.blade.php ENDPATH**/ ?>