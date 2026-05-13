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
        <div>
            <h1 class="ty-page-title">Submission Status</h1>
            <p class="ty-page-subtitle">Locations and itineraries you have submitted</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = ['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('traveler.submission-status.index', ['status' => $key])); ?>" class="ty-chip <?php echo e($selectedStatus === $key ? 'ty-chip-active' : ''); ?>">
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="flex flex-wrap items-start gap-4 rounded-2xl border border-slate-200 bg-white p-4">
                    <img src="<?php echo e(\App\Support\ImageCatalog::resolve($item['image'], \App\Support\ImageCatalog::destination($item['title'], $item['subtitle']))); ?>" alt="<?php echo e($item['title']); ?>" class="h-16 w-24 rounded-xl object-cover">
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-slate-900">
                            <?php echo e($item['title']); ?>

                            <?php ($badgeClass = $item['status'] === 'approved' ? 'bg-[#155DFC]/10 text-[#155DFC]' : ($item['status'] === 'rejected' ? 'bg-[#155DFC]/10 text-[#155DFC]' : 'bg-[#155DFC]/10 text-[#155DFC]')); ?>
                            <span class="ml-2 rounded-full px-2 py-1 text-xs font-semibold <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($item['status'])); ?></span>
                        </h3>
                        <p class="text-slate-500"><?php echo e($item['subtitle']); ?> · Submitted on <?php echo e($item['submitted_at']->format('M d, Y')); ?></p>
                        <?php if($item['message']): ?>
                            <p class="text-sm text-[#155DFC]"><?php echo e($item['message']); ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                    No submissions available yet.
                </div>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\submission-status\index.blade.php ENDPATH**/ ?>