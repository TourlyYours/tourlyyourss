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
            <h1 class="ty-page-title !text-xl md:!text-2xl">Reports & Logs</h1>
            <p class="ty-page-subtitle !text-xs md:!text-sm">Audit trail for moderation, verification, and user management actions.</p>
        </div>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900"><?php echo e($summary['actions']); ?></p><p class="text-sm text-slate-500">Total Actions Logged</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900"><?php echo e($summary['approvals']); ?></p><p class="text-sm text-slate-500">Approvals</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900"><?php echo e($summary['rejections']); ?></p><p class="text-sm text-slate-500">Rejections</p></article>
            <article class="ty-card text-center"><p class="text-5xl font-bold text-slate-900"><?php echo e($summary['suspensions']); ?></p><p class="text-sm text-slate-500">User Suspensions</p></article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 p-4">
                <form method="GET" action="<?php echo e(route('admin.reports-logs')); ?>" class="flex flex-wrap gap-2">
                    <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-xs" placeholder="Search submissions">
                    <select name="status" class="ty-input max-w-[160px]">
                        <option value="all" <?php if($status === 'all'): echo 'selected'; endif; ?>>All Status</option>
                        <option value="approved" <?php if($status === 'approved'): echo 'selected'; endif; ?>>Approved</option>
                        <option value="rejected" <?php if($status === 'rejected'): echo 'selected'; endif; ?>>Rejected</option>
                        <option value="pending" <?php if($status === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                    </select>
                    <button class="ty-btn-secondary">Apply</button>
                </form>
            </div>
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Category</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                        <th class="px-4 py-3 font-semibold">Subject</th>
                        <th class="px-4 py-3 font-semibold">Performed By</th>
                        <th class="px-4 py-3 font-semibold">Target User</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($actionClass = str_contains(strtolower($log['action']), 'approved') ? 'bg-emerald-50 text-emerald-700' : (str_contains(strtolower($log['action']), 'rejected') ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?php echo e($log['category']); ?></span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($actionClass); ?>"><?php echo e($log['action']); ?></span></td>
                            <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($log['subject']); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($log['performed_by']); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($log['target_user']); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($log['at']->format('M d, Y h:i A')); ?></td>
                            <td class="px-4 py-3 text-slate-500"><?php echo e($log['notes']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-6 text-slate-500">No logs yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <?php if($logs->total() > 0): ?>
                    <span>Showing <?php echo e($logs->firstItem()); ?> to <?php echo e($logs->lastItem()); ?> of <?php echo e($logs->total()); ?> results</span>
                <?php else: ?>
                    <span>Showing 0 results</span>
                <?php endif; ?>
                <?php echo e($logs->links()); ?>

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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\reports-logs.blade.php ENDPATH**/ ?>