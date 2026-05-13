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
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="ty-page-title">My Reviews</h1>
                <p class="ty-page-subtitle">Reviews you've written</p>
            </div>
            <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="ty-btn-primary">Review a Destination</a>
        </div>

        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex gap-3">
                            <img src="<?php echo e(\App\Support\ImageCatalog::resolve($review->destination?->cover_image_url, \App\Support\ImageCatalog::destination($review->destination?->name, $review->destination?->province))); ?>" alt="<?php echo e($review->destination?->name); ?>" class="h-16 w-32 rounded-xl object-cover">
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900"><?php echo e($review->destination?->name ?? 'Destination'); ?></h3>
                                <p class="text-sm text-slate-500"><?php echo e($review->destination?->province); ?></p>
                                <p class="mt-1 text-slate-600"><?php echo e($review->review ?: 'No text review provided.'); ?></p>
                                <?php if($review->destination): ?>
                                    <a href="<?php echo e(route('traveler.destinations.show', $review->destination)); ?>" class="mt-2 inline-flex text-sm font-semibold text-slate-500">✎ Edit</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="font-semibold text-[#155DFC]"><?php echo e(str_repeat('★', (int) $review->rating)); ?><?php echo e(str_repeat('☆', 5 - (int) $review->rating)); ?></p>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">No reviews yet.</div>
            <?php endif; ?>
        </div>

        <div><?php echo e($reviews->links()); ?></div>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\reviews\index.blade.php ENDPATH**/ ?>