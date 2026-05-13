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
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">My Itineraries</h1>
                <p class="mt-0.5 text-sm text-slate-600">Your saved and AI-generated travel plans.</p>
            </div>
            <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Generate New
            </a>
        </section>

        <section>
            <form method="GET" action="<?php echo e(route('traveler.itineraries.index')); ?>" class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[260px] flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input
                        type="search"
                        name="q"
                        value="<?php echo e($filters['q'] ?? ''); ?>"
                        placeholder="Search itineraries..."
                        class="ty-input !py-2 pl-11 text-sm"
                    >
                </div>

                <select name="status" onchange="this.form.submit()" class="ty-input !w-auto !py-2 !pr-10 text-sm !ring-0 focus:!ring-0 focus:!border-slate-200">
                    <option value="all" <?php if(($filters['status'] ?? 'all') === 'all'): echo 'selected'; endif; ?>>All Status</option>
                    <option value="saved" <?php if(($filters['status'] ?? 'all') === 'saved'): echo 'selected'; endif; ?>>Saved</option>
                    <option value="generated" <?php if(($filters['status'] ?? 'all') === 'generated'): echo 'selected'; endif; ?>>Generated</option>
                </select>

            </form>
        </section>

        <section class="grid gap-3 xl:grid-cols-[minmax(0,1fr)_300px]">
            <div class="grid gap-3 md:grid-cols-2 2xl:grid-cols-3">
                <?php $__empty_1 = true; $__currentLoopData = $itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $themeLabel = strtoupper((string) ($itinerary->travel_pace ?? 'balanced'));
                        $sourceLabel = match ($itinerary->source_type) {
                            'ai_generated' => 'Generated',
                            'community_submission' => 'Saved',
                            default => 'Saved',
                        };
                        $budgetMin = $itinerary->budget_min;
                        $budgetMax = $itinerary->budget_max;
                        $budgetText = ($budgetMin || $budgetMax)
                            ? 'Est. P' . number_format((int) ($budgetMin ?: 0)) . '-' . number_format((int) ($budgetMax ?: $budgetMin ?: 0))
                            : 'Est. Flexible budget';
                    ?>
                    <article class="rounded-xl border border-slate-200 bg-white p-3">
                        <div class="flex items-start justify-between gap-2">
                            <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-blue-600"><?php echo e($themeLabel); ?></span>
                            <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-600"><?php echo e($sourceLabel); ?></span>
                        </div>

                        <h3 class="mt-2 line-clamp-2 text-[1.05rem] font-bold leading-tight text-slate-900"><?php echo e($itinerary->title); ?></h3>

                        <div class="mt-2 space-y-1 text-[12px] text-slate-600">
                            <p class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path><circle cx="12" cy="11" r="2.5"></circle></svg>
                                <?php echo e($itinerary->destination_scope ?: 'CALABARZON'); ?>

                            </p>
                            <p class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                                <?php echo e($itinerary->total_days); ?> <?php echo e(\Illuminate\Support\Str::plural('day', (int) $itinerary->total_days)); ?>

                            </p>
                            <p class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M14.5 9a2.5 2.5 0 0 0-5 0c0 3.5 5 2 5 5a2.5 2.5 0 0 1-5 0"></path><path d="M12 7v10"></path></svg>
                                <?php echo e($budgetText); ?>

                            </p>
                            <p class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 2v4M16 2v4"></path><rect x="3" y="6" width="18" height="15" rx="2"></rect></svg>
                                <?php echo e($itinerary->trip_start_date?->format('M j, Y') ?: 'Flexible date'); ?>

                            </p>
                        </div>

                        <a href="<?php echo e(route('traveler.itineraries.show', $itinerary)); ?>" class="mt-2.5 inline-flex items-center gap-1 text-[13px] font-semibold text-blue-600 transition hover:text-blue-700">
                            View Details
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 5 7 7-7 7"></path>
                            </svg>
                        </a>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-600 md:col-span-2 2xl:col-span-3">
                        No itineraries found. Create your first plan with the AI itinerary generator.
                    </div>
                <?php endif; ?>
            </div>

            <aside class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5 xl:self-start">
                <p class="text-lg font-bold leading-tight text-blue-800">Build Your Next Route</p>
                <p class="mt-1.5 text-sm leading-6 text-slate-600">
                    Quickly move from inspiration to planning. Open your saved trips, adjust details, or generate a fresh itinerary in a few clicks.
                </p>

                <div class="mt-3 space-y-2">
                    <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                        Generate New Itinerary
                    </a>
                    <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Browse Destinations
                    </a>
                </div>

                <div class="mt-3 rounded-xl bg-white p-3">
                    <p class="text-sm font-semibold text-slate-600">Quick Tips</p>
                    <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                        <li>Use search to find trips by place name.</li>
                        <li>Switch status to separate saved vs generated.</li>
                        <li>Open details to edit dates and budget.</li>
                    </ul>
                </div>
            </aside>
        </section>

        <?php if($itineraries->hasPages()): ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <?php echo e($itineraries->links()); ?>

            </div>
        <?php endif; ?>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\itineraries\index.blade.php ENDPATH**/ ?>