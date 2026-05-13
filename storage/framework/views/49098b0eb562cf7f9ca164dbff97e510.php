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

    <div class="ty-page space-y-4">
        <div>
            <h1 class="ty-page-title">Package Moderation</h1>
            <p class="ty-page-subtitle">Review agency package visibility and moderation status before publication.</p>
        </div>

        <form method="GET" action="<?php echo e(route('admin.moderation.packages')); ?>" class="flex flex-wrap gap-2">
            <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-sm" placeholder="Search packages or agencies">
            <select name="status" class="ty-input max-w-[170px]">
                <?php $__currentLoopData = ['pending', 'approved', 'rejected', 'all']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($filter); ?>" <?php if($status === $filter): echo 'selected'; endif; ?>><?php echo e(ucfirst($filter)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="ty-btn-secondary">Apply</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Package</th>
                        <th class="px-4 py-3 font-semibold">Agency</th>
                        <th class="px-4 py-3 font-semibold">Visibility</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Updated</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($statusClass = $package->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($package->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900"><?php echo e($package->title); ?></p>
                                <p class="text-xs text-slate-500 line-clamp-1"><?php echo e($package->description ?: 'No description provided.'); ?></p>
                            </td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($package->agencyProfile?->agency_name ?? 'Unknown'); ?></td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($package->visibility_status === 'published' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700'); ?>">
                                    <?php echo e(ucfirst($package->visibility_status)); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($statusClass); ?>"><?php echo e(ucfirst($package->moderation_status)); ?></span></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($package->updated_at->format('M d, Y')); ?></td>
                            <td class="px-4 py-3"><a href="<?php echo e(route('admin.moderation.packages.show', $package)); ?>" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No packages found for this filter.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing <?php echo e($packages->count()); ?> of <?php echo e($packages->total()); ?> submissions</span>
                <?php echo e($packages->links()); ?>

            </div>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\moderation\packages.blade.php ENDPATH**/ ?>