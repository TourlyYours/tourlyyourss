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
        <a href="<?php echo e(route('traveler.agencies.index')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">← Back to Travel Agencies</a>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="h-28 bg-gradient-to-r from-[#155DFC]/25 to-[#155DFC]/10"></div>
            <div class="-mt-6 p-5">
                <div class="mb-3 flex items-start gap-4">
                    <img src="<?php echo e(\App\Support\ImageCatalog::agency($agency->agency_name, $agency->province)); ?>" alt="<?php echo e($agency->agency_name); ?>" class="h-16 w-16 rounded-xl border-2 border-white object-cover">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900"><?php echo e($agency->agency_name); ?> <span class="text-[#155DFC]">🛡</span></h1>
                        <p class="text-slate-500"><?php echo e($agency->province); ?>, Philippines</p>
                    </div>
                </div>
                <p class="max-w-3xl text-slate-600"><?php echo e($agency->description ?: 'Agency profile information will be updated soon.'); ?></p>
            </div>
        </section>

        <section id="contact-links" class="ty-card">
            <h2 class="text-2xl font-bold text-slate-900">Contact & Links</h2>
            <p class="mt-1 text-sm text-slate-500">Contacting an agency opens an external verified link and logs a non-transactional referral click.</p>
            <div class="mt-3 space-y-2">
                <?php if($agency->facebook_url): ?>
                    <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'facebook'])); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">facebook.com/<?php echo e(parse_url($agency->facebook_url, PHP_URL_PATH) ?: $agency->agency_name); ?> <span>↗</span></a>
                <?php endif; ?>
                <?php if($agency->instagram_url): ?>
                    <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'instagram'])); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">instagram.com/<?php echo e(parse_url($agency->instagram_url, PHP_URL_PATH) ?: $agency->agency_name); ?> <span>↗</span></a>
                <?php endif; ?>
                <?php if($agency->phone): ?>
                    <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'phone'])); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3"><?php echo e($agency->phone); ?> <span>↗</span></a>
                <?php endif; ?>
                <?php if($agency->contact_link): ?>
                    <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'contact_link'])); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3"><?php echo e($agency->contact_link); ?> <span>↗</span></a>
                <?php endif; ?>
                <?php if($agency->website): ?>
                    <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'website'])); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3"><?php echo e($agency->website); ?> <span>↗</span></a>
                <?php endif; ?>
            </div>
            <p class="mt-3 text-center text-sm text-slate-400">All links are externally verified. TourlyYours does not process bookings directly.</p>
        </section>

        <section class="space-y-2">
            <h2 class="text-2xl font-bold text-slate-900">Tour Packages</h2>
            <?php $__empty_1 = true; $__currentLoopData = $agency->packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($statusClass = $package->moderation_status === 'approved' ? 'bg-[#155DFC]/10 text-[#155DFC]' : ($package->moderation_status === 'rejected' ? 'bg-[#155DFC]/10 text-[#155DFC]' : 'bg-[#155DFC]/10 text-[#155DFC]')); ?>
                <?php ($isPublished = $package->visibility_status === 'published'); ?>
                <?php ($isActionable = $isPublished && $package->moderation_status === 'approved'); ?>
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xl font-bold text-slate-900"><?php echo e($package->title); ?></h3>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($statusClass); ?>"><?php echo e(ucfirst($package->moderation_status)); ?></span>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($isPublished ? 'bg-[#155DFC]/10 text-[#155DFC]' : 'bg-slate-100 text-slate-600'); ?>">
                                    <?php echo e(ucfirst($package->visibility_status)); ?>

                                </span>
                            </div>
                            <p class="text-sm text-slate-500"><?php echo e($package->duration_days); ?> days · Php <?php echo e(number_format((int) $package->price_from)); ?> - <?php echo e(number_format((int) $package->price_to)); ?></p>
                            <?php if(! $isActionable): ?>
                                <p class="mt-1 text-xs text-slate-500">
                                    <?php if(! $isPublished): ?>
                                        Hidden by agency (draft).
                                    <?php elseif($package->moderation_status === 'pending'): ?>
                                        Currently under admin moderation.
                                    <?php else: ?>
                                        Not available for contact.
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <?php if($isActionable && $package->contact_link): ?>
                            <a href="<?php echo e(route('traveler.agencies.contact', ['agencyProfile' => $agency, 'target' => 'package', 'package_id' => $package->id])); ?>" class="ty-btn-secondary">Open verified contact</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">No package records found for this agency.</div>
            <?php endif; ?>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\agencies\show.blade.php ENDPATH**/ ?>