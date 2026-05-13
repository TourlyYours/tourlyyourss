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
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">Tour Packages</h1>
                <p class="mt-1 text-sm text-slate-500 md:text-base">Manage your agency offerings</p>
            </div>
            <a href="<?php echo e(route('agency.packages.create')); ?>" class="ty-btn-primary">+ Add Package</a>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $packages ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($badge = $package->visibility_status === 'published' ? 'Active' : 'Draft'); ?>
                <?php ($badgeClass = $badge === 'Active' ? 'bg-[#155DFC]/100' : 'bg-slate-400'); ?>
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="relative">
                        <img src="<?php echo e(\App\Support\ImageCatalog::itinerary($package->title, $package->agencyProfile?->province)); ?>" alt="<?php echo e($package->title); ?>" class="h-44 w-full object-cover">
                        <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold text-white <?php echo e($badgeClass); ?>"><?php echo e($badge); ?></span>
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900"><?php echo e($package->title); ?></h3>
                                <p class="text-sm text-slate-500"><?php echo e($package->duration_days); ?> <?php echo e(str('day')->plural($package->duration_days)); ?> · ₱<?php echo e(number_format((int) $package->price_from)); ?>/person</p>
                            </div>
                            <a href="<?php echo e(route('agency.packages.edit', $package)); ?>" class="ty-btn-secondary !px-2">⋮</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
                    No tour packages yet.
                </div>
            <?php endif; ?>
        </div>

        <?php if($packages): ?>
            <?php echo e($packages->links()); ?>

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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\agency\packages\index.blade.php ENDPATH**/ ?>