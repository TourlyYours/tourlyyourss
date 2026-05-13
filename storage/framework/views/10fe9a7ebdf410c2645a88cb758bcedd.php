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

    <?php ($isActionable = $agency->verification_status === 'pending'); ?>
    <?php ($statusClass = $agency->verification_status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($agency->verification_status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200')); ?>

    <div class="ty-page space-y-4" x-data="{ confirmAction: null }" @keydown.escape.window="confirmAction = null">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <a href="<?php echo e(route('admin.agency-verification')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600">← Back</a>
                <h1 class="mt-1 text-3xl font-bold text-slate-900"><?php echo e($agency->agency_name); ?></h1>
                <p class="text-sm text-slate-500">Agency Verification Review</p>
            </div>
            <div class="space-y-2 text-right">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-semibold <?php echo e($statusClass); ?>">
                    <?php echo e(ucfirst($agency->verification_status)); ?>

                </span>
                <p class="text-xs text-slate-500"><?php echo e($isActionable ? 'Action available' : 'Finalized'); ?></p>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-[2fr,1fr]">
            <section class="space-y-3">
                <article class="ty-card">
                    <div class="mb-3 flex items-start gap-3">
                        <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-50 text-blue-600">🏢</div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900"><?php echo e($agency->agency_name); ?></h2>
                            <p class="text-sm text-slate-500"><?php echo e($agency->province ?: 'Batangas City, Batangas'); ?></p>
                            <p class="text-xs text-slate-400">Registered: <?php echo e($agency->created_at->format('M d, Y')); ?></p>
                        </div>
                    </div>

                    <div class="grid gap-3 md:grid-cols-2 text-sm">
                        <div>
                            <p class="text-slate-400">Email</p>
                            <p class="font-semibold text-slate-800"><?php echo e($agency->user?->email); ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Phone</p>
                            <p class="font-semibold text-slate-800"><?php echo e($agency->phone ?: '+63 917 123 4567'); ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Website</p>
                            <p class="font-semibold text-slate-800"><?php echo e($agency->website ?: 'https://'.$agency->slug.'.ph'); ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Location</p>
                            <p class="font-semibold text-slate-800"><?php echo e($agency->province ?: 'Batangas City, Batangas'); ?></p>
                        </div>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-semibold text-slate-900">Agency Profile Summary</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        <?php echo e($agency->description ?: 'This travel agency serves CALABARZON with focus on adventure and eco-tourism packages for groups and independent travelers.'); ?>

                    </p>
                </article>

                <article class="ty-card">
                    <h3 class="text-base font-semibold text-slate-900">Listed Tour Packages (<?php echo e($agency->packages->count()); ?>)</h3>
                    <div class="mt-3 space-y-2">
                        <?php $__empty_1 = true; $__currentLoopData = $agency->packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center gap-2 border-b border-slate-100 pb-2 last:border-b-0">
                                <span class="grid h-6 w-6 place-items-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700"><?php echo e($loop->iteration); ?></span>
                                <span class="text-sm font-medium text-slate-800"><?php echo e($package->title); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-slate-500">No package entries yet.</p>
                        <?php endif; ?>
                    </div>
                </article>

                <article class="ty-card">
                    <h3 class="mb-2 text-base font-semibold text-slate-900">Verification Documents</h3>
                    <div class="space-y-2">
                        <?php $__currentLoopData = ['Taal Volcano Hiking Package', 'Mayor\'s Permit', 'Agency License (DOT)', 'TIN Certificate']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2">
                                <span class="text-sm font-medium text-slate-700"><?php echo e($doc); ?></span>
                                <span class="text-sm font-semibold text-emerald-600">◉ Uploaded</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </article>

                <article class="rounded-2xl border border-indigo-200 bg-indigo-100/60 p-4">
                    <p class="text-sm font-semibold text-indigo-700">Upon approval, this agency will gain access to:</p>
                    <ul class="mt-2 space-y-1 text-xs text-indigo-700">
                        <li>○ Agency dashboard and profile</li>
                        <li>○ Tour package management</li>
                        <li>○ Visibility to traveler recommendations</li>
                        <li>○ Platform communication features</li>
                    </ul>
                </article>

            </section>

            <aside class="space-y-3">
                <article class="ty-card h-fit">
                    <?php if($isActionable): ?>
                        <p class="text-sm text-amber-600">⚠ Review all details before taking action.</p>
                        <div class="mt-3 flex gap-2">
                            <button type="button" @click="confirmAction = 'rejected'" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600">Reject</button>
                            <button type="button" @click="confirmAction = 'approved'" class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-600">Approve</button>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-slate-600">
                            This registration is already moderated as
                            <span class="font-semibold"><?php echo e(ucfirst($agency->verification_status)); ?></span>.
                        </p>
                    <?php endif; ?>
                </article>

                <article class="h-fit rounded-2xl border border-blue-300 bg-blue-100/70 p-3">
                    <div class="mb-2 flex items-center justify-between">
                        <h3 class="text-base font-semibold text-blue-900">✦ AI-Assisted Review Support</h3>
                        <span class="rounded-full bg-white px-2 py-1 text-[10px] font-semibold text-blue-700">Auto-generated</span>
                    </div>
                    <div class="space-y-2 text-xs">
                        <div class="rounded-xl bg-white p-3">
                            <p class="mb-1 font-semibold text-slate-900">Summary</p>
                            <p class="text-slate-600">Agency profile and required business details are complete.</p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="mb-1 font-semibold text-slate-900">Classification</p>
                            <p class="text-slate-600">Type: Travel Agency · Location: <?php echo e($agency->province ?: 'CALABARZON'); ?></p>
                        </div>
                        <div class="rounded-xl bg-white p-3">
                            <p class="mb-1 font-semibold text-slate-900">Recommendation</p>
                            <p class="text-slate-600">All verification documents appear present and valid. Recommend approval.</p>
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
                        <p class="mt-2 text-sm text-slate-500">This will approve the agency and make it visible on the platform. This action will be recorded in the moderation logs.</p>
                        <form method="POST" action="<?php echo e(route('admin.agency-verification.update-status', $agency)); ?>" class="mt-5 flex justify-end gap-2">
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
                        <p class="mt-2 text-sm text-slate-500">This action will reject the submission and notify the agency. You may add a reason below.</p>
                        <form method="POST" action="<?php echo e(route('admin.agency-verification.update-status', $agency)); ?>" class="mt-4 space-y-3">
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\agency-verification\show.blade.php ENDPATH**/ ?>