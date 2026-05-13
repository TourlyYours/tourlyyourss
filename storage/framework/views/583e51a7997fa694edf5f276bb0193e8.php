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
                <h1 class="ty-page-title !text-xl md:!text-2xl">Agency Verification</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review and verify partner travel agencies.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                <?php echo e($stats['pending']); ?> pending review
            </span>
        </div>

        <form method="GET" action="<?php echo e(route('admin.agency-verification')); ?>" class="flex flex-wrap gap-2">
            <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-sm" placeholder="Search submissions...">
            <select name="status" class="ty-input max-w-[170px]">
                <?php $__currentLoopData = ['all', 'pending', 'approved', 'rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($filter); ?>" <?php if($status === $filter): echo 'selected'; endif; ?>><?php echo e(ucfirst($filter)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Agency</th>
                        <th class="px-4 py-3 font-semibold">Contact</th>
                        <th class="px-4 py-3 font-semibold">Location</th>
                        <th class="px-4 py-3 font-semibold">Packages</th>
                        <th class="px-4 py-3 font-semibold">Submitted</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $agencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($badgeClass = $agency->verification_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($agency->verification_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900"><?php echo e($agency->agency_name); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($agency->website ?: 'www.'.$agency->slug.'.com.ph'); ?></p>
                            </td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($agency->user?->email); ?><br><?php echo e($agency->phone ?: '+63 9XX XXX XXXX'); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($agency->province ?: 'CALABARZON'); ?></td>
                            <td class="px-4 py-3 font-semibold text-slate-700"><?php echo e($agency->packages()->count()); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e(optional($agency->verification_submitted_at ?? $agency->created_at)->format('M d, Y')); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($agency->verification_status)); ?></span></td>
                            <td class="px-4 py-3"><a href="<?php echo e(route('admin.agency-verification.show', $agency)); ?>" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No agency requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing <?php echo e($agencies->count()); ?> of <?php echo e($agencies->total()); ?> submissions</span>
                <?php echo e($agencies->links()); ?>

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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\agency-verification\index.blade.php ENDPATH**/ ?>