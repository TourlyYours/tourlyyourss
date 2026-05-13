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
        $pendingCount = $items->where('status', 'pending')->count();
        $approvedCount = $items->where('status', 'approved')->count();
        $rejectedCount = $items->where('status', 'rejected')->count();
    ?>

    <div class="ty-page space-y-4">
        <section class="space-y-0.5">
            <h1 class="text-xl font-bold text-slate-900 md:text-[1.75rem]">Submission Status</h1>
            <p class="text-sm text-slate-600">Track your submitted destinations and itineraries in one place.</p>
        </section>

        <section class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_360px] xl:grid-cols-[minmax(0,1fr)_420px]">
            <div class="space-y-3.5">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-2.5">
                    <p class="text-sm leading-6 text-slate-700">
                        Status updates reflect moderation review results. Approved submissions become available across the platform.
                    </p>
                </article>

                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = ['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('traveler.submission-status.index', ['status' => $key])); ?>" class="ty-chip <?php echo e($selectedStatus === $key ? 'ty-chip-active' : ''); ?>">
                            <?php echo e($label); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $badgeClass = match ($item['status']) {
                                'approved' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        ?>
                        <article class="rounded-2xl border border-slate-200 bg-white p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-base font-medium text-slate-900"><?php echo e($item['title']); ?></h3>
                                    <p class="mt-0.5 text-sm text-slate-500"><?php echo e($item['subtitle']); ?> · Submitted <?php echo e($item['submitted_at']->format('M d, Y')); ?></p>
                                </div>
                                <span class="inline-flex shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($item['status'])); ?></span>
                            </div>
                            <?php if($item['message']): ?>
                                <p class="mt-2 text-sm text-[#2452C8]"><?php echo e($item['message']); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                            No submissions available yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="w-full space-y-3.5 xl:sticky xl:top-5 xl:self-start">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-3">
                    <h3 class="text-lg font-bold leading-tight text-blue-800">Submission Summary</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Quick overview of your latest moderation results.</p>
                    <div class="mt-3 rounded-xl bg-white p-3">
                        <p class="text-sm font-semibold text-slate-600">Current Counts</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li><?php echo e($pendingCount); ?> pending</li>
                            <li><?php echo e($approvedCount); ?> approved</li>
                            <li><?php echo e($rejectedCount); ?> rejected</li>
                        </ul>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-3">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">What To Do Next</h3>
                    <div class="mt-2 space-y-2">
                        <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Submit New Destination
                        </a>
                        <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Generate New Itinerary
                        </a>
                    </div>
                </article>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/submission-status/index.blade.php ENDPATH**/ ?>