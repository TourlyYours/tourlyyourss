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
     <?php $__env->slot('header', null, []); ?> 
        <?php echo $__env->make('admin.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
     <?php $__env->endSlot(); ?>

    <?php
        $months = collect($userGrowth)->keys()->values();
        $growthValues = collect($userGrowth)->values();
        $destinationValues = collect($destinationSubmissions)->values();
    ?>

    <div class="ty-page space-y-4">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="8" cy="9" r="3"></circle>
                            <circle cx="16" cy="9" r="3"></circle>
                            <path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['travelers'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Total Travelers</p>
                        <p class="mt-1 text-[13px] font-medium text-blue-600">+12 this week</p>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                            <path d="M8 7V5h8v2M7 12h10"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['registered_agencies'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Registered Agencies</p>
                        <p class="mt-1 text-[13px] font-medium text-violet-600">+<?php echo e($stats['pending_agencies']); ?> pending</p>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['approved_destinations'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Approved Destinations</p>
                        <p class="mt-1 text-[13px] font-medium text-emerald-600">+5 this month</p>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['pending_reviews'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Pending Reviews</p>
                        <p class="mt-1 text-[13px] font-medium text-amber-500">Needs Attention</p>
                    </div>
                </div>
            </article>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">User Growth</h2>
                        <p class="text-sm text-slate-500">Total registered users over time</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm text-slate-500">
                        Last 7 months
                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path d="m5.5 7 4.5 5 4.5-5h-9Z"/></svg>
                    </span>
                </div>

                <div id="chart-user-growth" class="mt-4 h-[290px]"
                     data-categories='<?php echo json_encode($months, 15, 512) ?>'
                     data-series='<?php echo json_encode($growthValues, 15, 512) ?>'></div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Destination Submissions</h2>
                        <p class="text-sm text-slate-500">Community contributions per month</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm text-slate-500">
                        Last 7 months
                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path d="m5.5 7 4.5 5 4.5-5h-9Z"/></svg>
                    </span>
                </div>

                <div id="chart-destination-submissions" class="mt-4 h-[290px]"
                     data-categories='<?php echo json_encode($months, 15, 512) ?>'
                     data-series='<?php echo json_encode($destinationValues, 15, 512) ?>'></div>
            </article>
        </section>

        <section class="grid gap-4 lg:grid-cols-[2fr,1fr]">
            <article class="rounded-2xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h2 class="text-xl font-bold text-slate-900">Recent Activity</h2>
                    <a href="<?php echo e(route('admin.reports-logs')); ?>" class="text-sm font-semibold text-blue-600">View All</a>
                </div>
                <div class="divide-y divide-slate-100">
                    <?php $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-start gap-3 px-4 py-3">
                            <span class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                                    <circle cx="12" cy="10" r="2.5"></circle>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-slate-700"><?php echo e($activity['text']); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($activity['time']->diffForHumans()); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-4">
                <h2 class="flex items-center gap-2 text-xl font-bold text-slate-900">
                    <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 9v4M12 17h.01"></path>
                        <path d="M10.3 3.8 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z"></path>
                    </svg>
                    System Alerts
                </h2>
                <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-sm">
                    <p class="font-semibold text-amber-700"><?php echo e($stats['pending_agencies']); ?> Agencies Pending</p>
                    <p class="text-xs text-amber-700">Awaiting identity verification</p>
                </div>
                <div class="mt-3 rounded-xl border border-blue-300 bg-blue-50 p-3 text-sm">
                    <p class="font-semibold text-blue-700"><?php echo e($stats['pending_destinations'] + $stats['pending_itineraries']); ?> Submissions Pending</p>
                    <p class="text-xs text-blue-700">Awaiting moderation</p>
                </div>
                <a href="<?php echo e(route('admin.moderate-content')); ?>" class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-[#2452C8] px-4 py-2.5 text-sm font-semibold text-white">Review Pending Items</a>
            </article>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>