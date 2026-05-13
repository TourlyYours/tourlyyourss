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
    <div class="ty-page space-y-5">
        <div>
            <h1 class="ty-page-title">Travel Agencies</h1>
            <p class="ty-page-subtitle">Trusted agencies to help with your journey</p>
        </div>

        <div class="rounded-xl border border-[#155DFC]/30 bg-[#155DFC]/10 px-4 py-3 text-sm font-semibold text-[#155DFC]">
            Agencies are ranked using your itinerary profile match. Contact happens through verified external links and is logged as a referral.
        </div>

        <div class="max-w-sm">
            <form method="GET" action="<?php echo e(route('traveler.agencies.index')); ?>">
                <input name="q" value="<?php echo e($q); ?>" class="ty-input" placeholder="Search agencies...">
            </form>
        </div>

        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $agencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex gap-3">
                            <img src="<?php echo e(\App\Support\ImageCatalog::agency($agency->agency_name, $agency->province)); ?>" alt="<?php echo e($agency->agency_name); ?>" class="h-20 w-20 rounded-xl object-cover">
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900"><?php echo e($agency->agency_name); ?> <span class="text-[#155DFC]">🛡</span></h3>
                                <p class="text-sm text-slate-500"><?php echo e($agency->packages->count()); ?> Packages · <?php echo e(number_format($agency->referrals_count / 1000, 1)); ?>k Referrals</p>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    <?php $__currentLoopData = collect($agency->packages->flatMap(fn($package) => $package->feature_tags ?? [])->take(3)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600"><?php echo e(ucwords(str_replace('_', ' ', $tag))); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                        <p class="font-semibold text-slate-700">★ <?php echo e(number_format($agency->avg_rating, 1)); ?></p>
                    </div>
                    <div class="mt-3">
                        <div class="h-2 rounded-full bg-[#155DFC]/15">
                            <div class="h-full rounded-full bg-[#155DFC]" style="width: <?php echo e($agency->match_percent); ?>%"></div>
                        </div>
                        <p class="mt-1 text-sm font-semibold <?php echo e($agency->match_percent >= 80 ? 'text-[#155DFC]' : ($agency->match_percent >= 50 ? 'text-[#155DFC]' : 'text-[#155DFC]')); ?>">
                            <?php echo e($agency->match_percent); ?>% Match
                        </p>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="<?php echo e(route('traveler.agencies.show', $agency)); ?>" class="ty-btn-primary !py-2">View Agency Details</a>
                        <a href="<?php echo e(route('traveler.agencies.show', $agency)); ?>#contact-links" class="ty-btn-secondary">Open Contact Options</a>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">No approved agencies yet.</div>
            <?php endif; ?>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\agencies\index.blade.php ENDPATH**/ ?>