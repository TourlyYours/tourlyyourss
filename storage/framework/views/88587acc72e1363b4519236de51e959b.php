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
    <div class="ty-page space-y-4">
        <section class="rounded-2xl bg-emerald-600 px-5 py-4 text-white">
            <div class="flex items-start gap-2.5">
                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 6a2 2 0 0 1 2-2h5v16H5a2 2 0 0 0-2 2V6Z"></path>
                    <path d="M21 6a2 2 0 0 0-2-2h-5v16h5a2 2 0 0 1 2 2V6Z"></path>
                </svg>
                <div>
                    <h1 class="text-[1.55rem] font-bold leading-tight">Community Itineraries</h1>
                    <p class="mt-1 max-w-2xl text-[0.98rem] text-emerald-50">
                        Browse travel plans shared by fellow CALABARZON travelers. Save any itinerary as a reference for your next adventure.
                    </p>
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <form method="GET" action="<?php echo e(route('traveler.community-itineraries.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                <div class="relative min-w-[250px] flex-1 md:max-w-md">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input type="hidden" name="theme" value="<?php echo e($selectedTheme); ?>">
                    <input name="q" value="<?php echo e($q); ?>" class="ty-input !py-2 pl-10 text-sm" placeholder="Search community itineraries...">
                </div>
                <button class="ty-btn-secondary !px-4 !py-2 !text-sm">Search</button>
            </form>

            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('traveler.community-itineraries.index', ['theme' => 'all', 'q' => $q])); ?>" class="ty-chip <?php echo e($selectedTheme === 'all' ? 'ty-chip-active' : ''); ?>">All Themes</a>
                <?php $__currentLoopData = ['Beach', 'Nature', 'Hiking', 'Culture', 'Adventure', 'Leisure']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('traveler.community-itineraries.index', ['theme' => strtolower($category), 'q' => $q])); ?>" class="ty-chip <?php echo e($selectedTheme === strtolower($category) ? 'ty-chip-active' : ''); ?>"><?php echo e($category); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <p class="text-sm text-slate-600"><?php echo e($itineraries->total()); ?> itineraries found</p>
        </section>

        <section class="grid items-start gap-3 xl:grid-cols-[minmax(0,1fr)_18.5rem]">
            <div class="space-y-4">
                <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                    <?php $__empty_1 = true; $__currentLoopData = $itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $themeLabel = strtoupper((string) ($itinerary->travel_pace ?? 'balanced'));
                            $duration = (int) ($itinerary->total_days ?? 0);
                            $durationText = $duration > 0 ? $duration.' '.\Illuminate\Support\Str::plural('day', $duration) : 'Flexible';
                            $budgetMin = (int) ($itinerary->budget_min ?? 0);
                            $budgetMax = (int) ($itinerary->budget_max ?? 0);
                            $budgetText = ($budgetMin || $budgetMax)
                                ? 'Est. ₱' . number_format($budgetMin ?: 0) . '–' . number_format($budgetMax ?: $budgetMin ?: 0)
                                : 'Est. Flexible budget';
                        ?>
                        <article class="rounded-2xl border border-slate-200 bg-white p-3">
                            <div class="flex items-start justify-between gap-2">
                                <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-blue-600"><?php echo e($themeLabel); ?></span>
                                <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-[#2452C8]">Shared</span>
                            </div>

                            <h3 class="mt-2 !text-[1.02rem] font-bold !leading-tight text-slate-900"><?php echo e($itinerary->title); ?></h3>

                            <div class="mt-2 space-y-1 !text-[0.9rem] text-slate-600">
                                <p class="flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                        <circle cx="12" cy="11" r="2.5"></circle>
                                    </svg>
                                    <?php echo e($itinerary->destination_scope ?: 'CALABARZON'); ?>

                                </p>
                                <p class="flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                    <?php echo e($durationText); ?>

                                </p>
                                <p class="flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 8v8"></path>
                                        <path d="M9 11h3"></path>
                                    </svg>
                                    <?php echo e($budgetText); ?>

                                </p>
                            </div>

                            <a href="<?php echo e(route('traveler.community-itineraries.show', $itinerary)); ?>" class="mt-2 inline-flex items-center gap-1 !text-[0.92rem] font-semibold text-[#2452C8] transition hover:text-[#1E43A6]">
                                View Details
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="m13 5 7 7-7 7"></path>
                                </svg>
                            </a>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php $__currentLoopData = $emptyFallback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $themeLabel = strtoupper((string) ($itinerary->travel_pace ?? 'balanced'));
                                $duration = (int) ($itinerary->total_days ?? 0);
                                $durationText = $duration > 0 ? $duration.' '.\Illuminate\Support\Str::plural('day', $duration) : 'Flexible';
                                $budgetMin = (int) ($itinerary->budget_min ?? 0);
                                $budgetMax = (int) ($itinerary->budget_max ?? 0);
                                $budgetText = ($budgetMin || $budgetMax)
                                    ? 'Est. ₱' . number_format($budgetMin ?: 0) . '–' . number_format($budgetMax ?: $budgetMin ?: 0)
                                    : 'Est. Flexible budget';
                            ?>
                            <article class="rounded-2xl border border-slate-200 bg-white p-3">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-blue-600"><?php echo e($themeLabel); ?></span>
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-[#2452C8]">Draft</span>
                                </div>
                                <h3 class="mt-2 !text-[1.02rem] font-bold !leading-tight text-slate-900"><?php echo e($itinerary->title); ?></h3>
                                <div class="mt-2 space-y-1 !text-[0.9rem] text-slate-600">
                                    <p class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                            <circle cx="12" cy="11" r="2.5"></circle>
                                        </svg>
                                        <?php echo e($itinerary->destination_scope ?: 'CALABARZON'); ?>

                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 7v5l3 2"></path>
                                        </svg>
                                        <?php echo e($durationText); ?>

                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 8v8"></path>
                                            <path d="M9 11h3"></path>
                                        </svg>
                                        <?php echo e($budgetText); ?>

                                    </p>
                                </div>
                                <a href="<?php echo e(route('traveler.itineraries.show', $itinerary)); ?>" class="mt-2 inline-flex items-center gap-1 !text-[0.92rem] font-semibold text-[#2452C8] transition hover:text-[#1E43A6]">
                                    View Details
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M5 12h14"></path>
                                        <path d="m13 5 7 7-7 7"></path>
                                    </svg>
                                </a>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>

                <?php if($itineraries->count() > 0): ?>
                    <?php echo e($itineraries->links()); ?>

                <?php endif; ?>
            </div>

            <aside class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5 xl:sticky xl:top-5">
                <p class="!text-lg font-bold !leading-tight text-blue-800">Build Your Next Route</p>
                <p class="mt-1.5 !text-sm !leading-6 text-slate-600">
                    Quickly move from inspiration to planning. Open your saved trips, adjust details, or generate a fresh itinerary in a few clicks.
                </p>

                <div class="mt-3 space-y-2">
                    <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">Generate New Itinerary</a>
                    <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Browse Destinations</a>
                </div>

                <div class="mt-3 rounded-xl bg-white p-3">
                    <p class="!text-sm font-semibold text-slate-600">Quick Tips</p>
                    <ul class="mt-1.5 space-y-1.5 !text-sm !leading-6 text-slate-700">
                        <li>Use search to find trips by place name.</li>
                        <li>Filter by theme to narrow your options.</li>
                        <li>Open details to copy an itinerary to your plans.</li>
                    </ul>
                </div>
            </aside>
        </section>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/community-itineraries/index.blade.php ENDPATH**/ ?>