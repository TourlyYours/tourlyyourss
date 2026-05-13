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
                <h1 class="ty-page-title !text-xl md:!text-2xl">Itinerary Moderation</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Review community-submitted itineraries before they go live.</p>
            </div>
            <span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-700">
                <?php echo e($itineraries->where('moderation_status', 'pending')->count()); ?> pending review
            </span>
        </div>

        <form method="GET" action="<?php echo e(route('admin.moderation.itineraries')); ?>" class="flex flex-wrap gap-2">
            <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-sm" placeholder="Search submissions...">
            <select name="status" class="ty-input max-w-[170px]">
                <?php $__currentLoopData = ['pending', 'draft', 'approved', 'rejected', 'all']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($filter); ?>" <?php if($status === $filter): echo 'selected'; endif; ?>><?php echo e(ucfirst($filter)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="ty-btn-secondary">Apply filters</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Itinerary Name</th>
                        <th class="px-4 py-3 font-semibold">Submitted By</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Days / Places</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($places = $itinerary->days()->withCount('stops')->get()->sum('stops_count')); ?>
                        <?php ($badgeClass = $itinerary->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($itinerary->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-semibold text-slate-900"><?php echo e($itinerary->title); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($itinerary->user?->name ?? $itinerary->user?->email ?? 'Unknown'); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($itinerary->created_at->format('M d, Y')); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($itinerary->total_days); ?> days · <?php echo e($places); ?> places</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($itinerary->moderation_status)); ?></span></td>
                            <td class="px-4 py-3"><a href="<?php echo e(route('admin.moderation.itineraries.show', $itinerary)); ?>" class="font-semibold text-blue-600">Review →</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No itineraries found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing <?php echo e($itineraries->count()); ?> of <?php echo e($itineraries->total()); ?> submissions</span>
                <?php echo e($itineraries->links()); ?>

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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\moderation\itineraries.blade.php ENDPATH**/ ?>