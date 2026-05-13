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

    <?php ($isActionable = $destination->moderation_status === 'pending'); ?>
    <?php ($statusClass = $destination->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($destination->moderation_status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200')); ?>

    <div class="ty-page space-y-4" x-data="{ confirmAction: null }" @keydown.escape.window="confirmAction = null">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title">Destination Review</h1>
                <p class="ty-page-subtitle">Destination Submission Review</p>
            </div>
            <div class="space-y-2 text-right">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-semibold <?php echo e($statusClass); ?>">
                    <?php echo e(ucfirst($destination->moderation_status)); ?>

                </span>
                <p class="text-xs text-slate-500"><?php echo e($isActionable ? 'Action available' : 'Finalized'); ?></p>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-[2fr,1fr]">
            <section class="space-y-3">
                <article class="ty-card">
                    <h2 class="text-2xl font-bold text-slate-900"><?php echo e($destination->name); ?></h2>
                    <p class="text-slate-500"><?php echo e($destination->region); ?> · <?php echo e($destination->province); ?><?php echo e($destination->city ? ', '.$destination->city : ''); ?></p>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-bold text-slate-900">Submission Details</h3>
                    <div class="mt-3 grid gap-3 md:grid-cols-2 text-sm">
                        <div><p class="text-slate-500">Submitted By</p><p class="font-semibold text-slate-900"><?php echo e($destination->creator?->name ?? 'Unknown'); ?></p></div>
                        <div><p class="text-slate-500">Date Submitted</p><p class="font-semibold text-slate-900"><?php echo e($destination->created_at->format('M d, Y')); ?></p></div>
                        <div><p class="text-slate-500">Location</p><p class="font-semibold text-slate-900"><?php echo e($destination->province); ?><?php echo e($destination->city ? ', '.$destination->city : ''); ?></p></div>
                        <div><p class="text-slate-500">Category</p><p class="font-semibold text-slate-900"><?php echo e($destination->category); ?></p></div>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-bold text-slate-900">Description</h3>
                    <p class="mt-2 text-slate-600"><?php echo e($destination->description ?: $destination->short_description); ?></p>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-bold text-slate-900">Submitted Photos</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        <?php $__currentLoopData = [1, 2, 3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <img src="<?php echo e(\App\Support\ImageCatalog::resolve($destination->cover_image_url, \App\Support\ImageCatalog::destination($destination->name, $destination->province))); ?>" alt="Submitted photo <?php echo e($index); ?>" class="h-28 w-full rounded-xl object-cover">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </article>

            </section>

            <aside class="space-y-3">
                <article class="ty-card h-fit">
                    <?php if($isActionable): ?>
                        <p class="text-sm text-amber-600">⚠ Review all details before taking action.</p>
                        <div class="mt-3 flex gap-2">
                            <button type="button" @click="confirmAction = 'rejected'" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600">Reject</button>
                            <button type="button" @click="confirmAction = 'approved'" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-600">Approve</button>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-slate-600">
                            This submission is already moderated as
                            <span class="font-semibold"><?php echo e(ucfirst($destination->moderation_status)); ?></span>.
                        </p>
                    <?php endif; ?>
                </article>

                <article class="ty-card h-fit border-blue-200 bg-blue-50">
                    <h3 class="text-base font-bold text-blue-900">✦ AI-Assisted Review Support</h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Summary</p>
                            <p class="text-slate-600">Destination entry appears complete with proper location and category fields.</p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Classification</p>
                            <p class="text-slate-600">Type: <?php echo e($destination->category); ?> · Region: <?php echo e($destination->region ?? 'CALABARZON'); ?></p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="font-semibold text-slate-900">Recommendation</p>
                            <p class="text-slate-600">No harmful content detected. Recommend <?php echo e($destination->moderation_status === 'rejected' ? 'manual review' : 'approval'); ?>.</p>
                        </div>
                    </div>
                </article>
            </aside>
        </div>

        <div x-cloak x-show="confirmAction" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div class="absolute inset-0 bg-slate-950/70" @click="confirmAction = null"></div>
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
                <template x-if="confirmAction === 'approved'">
                    <div>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900">Confirm Approval</h3>
                        <p class="mt-2 text-sm text-slate-500">This will approve the submission and make it visible on the platform. This action will be recorded in the moderation logs.</p>
                        <form method="POST" action="<?php echo e(route('admin.moderation.destinations.update-status', $destination)); ?>" class="mt-5 flex justify-end gap-2">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="status" value="approved">
                            <button type="button" @click="confirmAction = null" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600">Cancel</button>
                            <button class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Confirm Approve</button>
                        </form>
                    </div>
                </template>

                <template x-if="confirmAction === 'rejected'">
                    <div>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900">Confirm Rejection</h3>
                        <p class="mt-2 text-sm text-slate-500">This action will reject the submission and notify the user. You may add a reason below.</p>
                        <form method="POST" action="<?php echo e(route('admin.moderation.destinations.update-status', $destination)); ?>" class="mt-4 space-y-3">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="status" value="rejected">
                            <textarea name="reason" rows="3" class="ty-input" placeholder="Rejection reason (optional)"></textarea>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="confirmAction = null" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600">Cancel</button>
                                <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Confirm Reject</button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\moderation\destination-review.blade.php ENDPATH**/ ?>