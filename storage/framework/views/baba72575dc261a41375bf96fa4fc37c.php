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
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">Destination Moderation</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review and approve user-submitted destinations across CALABARZON.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                <?php echo e($destinations->where('moderation_status', 'pending')->count()); ?> pending review
            </span>
        </div>

        <form method="GET" action="<?php echo e(route('admin.moderation.destinations')); ?>" class="flex flex-wrap gap-2">
            <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-sm" placeholder="Search destinations...">
            <select name="province" class="ty-input max-w-[170px]">
                <option value="all" <?php if($province === 'all'): echo 'selected'; endif; ?>>All Provinces</option>
                <?php $__currentLoopData = $provinces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provinceName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($provinceName); ?>" <?php if($province === $provinceName): echo 'selected'; endif; ?>><?php echo e($provinceName); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="status" class="ty-input max-w-[170px]">
                <?php $__currentLoopData = ['pending', 'approved', 'rejected', 'all']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($filter); ?>" <?php if($status === $filter): echo 'selected'; endif; ?>><?php echo e(ucfirst($filter)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Destination Name</th>
                        <th class="px-4 py-3 font-semibold">Province</th>
                        <th class="px-4 py-3 font-semibold">Category</th>
                        <th class="px-4 py-3 font-semibold">Submitted By</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($badgeClass = $destination->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($destination->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($destination->name); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($destination->province); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?php echo e($destination->category); ?></span></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($destination->creator?->name ?? $destination->creator?->email ?? 'Unknown'); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($destination->created_at->format('M d, Y')); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($destination->moderation_status)); ?></span></td>
                            <td class="px-4 py-3"><a href="<?php echo e(route('admin.moderation.destinations.show', $destination)); ?>" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No destinations found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing <?php echo e($destinations->count()); ?> of <?php echo e($destinations->total()); ?> submissions</span>
                <?php echo e($destinations->links()); ?>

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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\moderation\destinations.blade.php ENDPATH**/ ?>