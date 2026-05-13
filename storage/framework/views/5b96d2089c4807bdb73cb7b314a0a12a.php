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
        $months = collect($monthlyReferrals)->keys()->values();
        $referralValues = collect($monthlyReferrals)->values();
    ?>

    <div class="ty-page space-y-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">Agency Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500 md:text-base">Overview of your agency performance</p>
        </div>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Active Packages</p>
                        <p class="mt-1 text-3xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['active_packages'])); ?></p>
                        <p class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m4 12 4-4 3 3 5-5"></path>
                                <path d="M12 6h4v4"></path>
                            </svg>
                            +8%
                            <span class="font-medium text-slate-400">vs last month</span>
                        </p>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 8h12M6 12h12M6 16h7"></path>
                            <rect x="4" y="5" width="16" height="14" rx="2"></rect>
                        </svg>
                    </span>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Total Referrals</p>
                        <p class="mt-1 text-3xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['referrals'])); ?></p>
                        <p class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m4 12 4-4 3 3 5-5"></path>
                                <path d="M12 6h4v4"></path>
                            </svg>
                            +15%
                            <span class="font-medium text-slate-400">vs last month</span>
                        </p>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Profile Views</p>
                        <p class="mt-1 text-3xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['profile_views'])); ?></p>
                        <p class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m4 12 4-4 3 3 5-5"></path>
                                <path d="M12 6h4v4"></path>
                            </svg>
                            +22%
                            <span class="font-medium text-slate-400">vs last month</span>
                        </p>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 17 9 11l4 4 7-7"></path>
                            <path d="M14 8h6v6"></path>
                        </svg>
                    </span>
                </div>
            </article>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Monthly Referrals</h2>
                <p class="text-sm text-slate-500 md:text-base">Travelers directed to your contact links</p>
            </div>

            <div id="chart-agency-monthly-referrals"
                 class="mt-4 h-[340px]"
                 data-categories='<?php echo json_encode($months, 15, 512) ?>'
                 data-series='<?php echo json_encode($referralValues, 15, 512) ?>'></div>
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


<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\agency\dashboard.blade.php ENDPATH**/ ?>