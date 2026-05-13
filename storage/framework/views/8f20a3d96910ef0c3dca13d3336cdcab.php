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
    <?php
        $visibleAgencies = collect($agencies->items());
        $highMatchCount = $visibleAgencies->where('match_percent', '>=', 80)->count();
    ?>

    <div class="ty-page space-y-4">
        <section class="space-y-0.5">
            <h1 class="text-2xl font-bold text-slate-900">Travel Agencies</h1>
            <p class="text-sm text-slate-600">Verified agencies recommended based on your travel profile and itinerary preferences.</p>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_300px]">
            <div class="space-y-3.5">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
                    <p class="flex items-center gap-2 text-lg font-bold leading-tight text-[#2452C8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m12 3-1.9 3.9L6 8.1l3 3-.7 4.2L12 13l3.7 2.3-.7-4.2 3-3-4.1-1.2Z"></path>
                        </svg>
                        Ranked by Content-Based Filtering (CBF)
                    </p>
                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        Agencies are ranked by similarity to your travel profile — style, interests, and itinerary history. Match scores are approximate indicators, not guarantees.
                    </p>
                </article>

                <form method="GET" action="<?php echo e(route('traveler.agencies.index')); ?>" class="max-w-sm">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                        </svg>
                        <input name="q" value="<?php echo e($q); ?>" class="ty-input !py-2.5 pl-11 text-sm" placeholder="Search agencies...">
                    </div>
                </form>

                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $agencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $rank = (($agencies->currentPage() - 1) * $agencies->perPage()) + $loop->iteration;
                            $primaryTag = collect($agency->packages->flatMap(fn ($package) => $package->feature_tags ?? []))->filter()->first();
                        ?>
                        <article class="rounded-2xl border border-slate-200 bg-white p-3.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-[#2452C8]">#<?php echo e($rank); ?></span>
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-[#2452C8]">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                                            <path d="M16 7V5a4 4 0 0 0-8 0v2"></path>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-2xl font-bold text-slate-900"><?php echo e($agency->agency_name); ?></h3>
                                        <p class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                                            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                                <circle cx="12" cy="11" r="2.5"></circle>
                                            </svg>
                                            <?php echo e($agency->province ?: 'CALABARZON'); ?>, CALABARZON
                                        </p>
                                        <?php if($primaryTag): ?>
                                            <p class="mt-0.5 text-sm font-medium text-[#2452C8]"><?php echo e(ucwords(str_replace('_', ' ', $primaryTag))); ?></p>
                                        <?php endif; ?>
                                        <p class="mt-1 text-sm leading-6 text-slate-600 line-clamp-2">
                                            <?php echo e($agency->description ?: 'Verified agency offering curated travel packages across CALABARZON.'); ?>

                                        </p>
                                        <p class="mt-1.5 text-sm font-semibold text-slate-700">★ <?php echo e(number_format($agency->avg_rating, 1)); ?> <span class="font-normal text-slate-500">(<?php echo e(30 + $rank * 4); ?>)</span></p>
                                    </div>
                                </div>

                                <div class="shrink-0 text-right">
                                    <span class="inline-flex rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-[#2452C8]"><?php echo e($agency->match_percent); ?>% match</span>
                                    <a href="<?php echo e(route('traveler.agencies.show', $agency)); ?>" class="mt-14 inline-flex items-center gap-1 text-sm font-semibold text-[#2452C8] hover:text-[#1E43A6]">
                                        View Agency
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">No approved agencies yet.</div>
                    <?php endif; ?>
                </div>

                <?php if($agencies->hasPages()): ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <?php echo e($agencies->links()); ?>

                    </div>
                <?php endif; ?>
            </div>

            <aside class="space-y-3.5 xl:sticky xl:top-5 xl:self-start">
                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-3.5">
                    <h3 class="text-lg font-bold leading-tight text-blue-800">Travel Fun Facts</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">
                        Quick CALABARZON facts while you compare agencies.
                    </p>
                    <div class="mt-3 rounded-xl bg-white p-3">
                        <p class="text-sm font-semibold text-slate-600">Did You Know?</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li>CALABARZON has 5 provinces and dozens of major heritage sites.</li>
                            <li>Batangas is one of the nearest diving destinations from Metro Manila.</li>
                            <li>Laguna and Quezon routes are popular for 2-3 day weekend trips.</li>
                        </ul>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-3.5">
                    <h3 class="text-lg font-bold leading-tight text-slate-900">Smart Booking Tips</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">
                        Keep this short checklist before contacting an agency.
                    </p>
                    <div class="mt-2 rounded-xl bg-slate-50 p-3">
                        <p class="text-sm font-semibold text-slate-600">Before You Book</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm leading-6 text-slate-700">
                            <li>Confirm what’s included in the package price.</li>
                            <li>Ask for pickup points, timing, and cancellation policy.</li>
                            <li>Compare at least 2 agencies before deciding.</li>
                        </ul>
                    </div>
                    <div class="mt-2 space-y-2">
                        <a href="<?php echo e(route('traveler.itineraries.index')); ?>" class="inline-flex w-full items-center justify-center rounded-lg bg-[#2452C8] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                            Match with My Itinerary
                        </a>
                        <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Explore More Places
                        </a>
                    </div>
                </article>
            </aside>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/agencies/index.blade.php ENDPATH**/ ?>