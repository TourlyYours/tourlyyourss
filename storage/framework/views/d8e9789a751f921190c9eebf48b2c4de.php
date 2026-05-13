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
        $firstName = explode(' ', $user->name)[0];
        $travelStyle = data_get($user->travelerProfile?->questionnaire_answers ?? [], 'travel_style');
        $travelStyleLabel = $travelStyle
            ? str_replace(' ', ' and ', ucwords(str_replace('_', ' ', $travelStyle)))
            : 'Balanced Explorer';
    ?>

    <div class="ty-page !pt-0 space-y-6 pb-10">
        <section class="sticky top-0 z-30 -mx-4 bg-slate-50 px-4 sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <div class="ty-admin-head min-h-[4.5rem]">
                <div class="ty-admin-search-wrap">
                    <svg class="h-4 w-4 text-slate-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input class="ty-input" placeholder="Search destinations, places, and experiences">
                </div>
                <div class="ty-admin-top-actions">
                    <button type="button" class="ty-topbar-icon-btn" aria-label="Notifications">
                        <svg class="h-4 w-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 17h5l-1.4-1.4a2 2 0 0 1-.6-1.4V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
                            <path d="M9 17a3 3 0 0 0 6 0"></path>
                        </svg>
                    </button>
                </div>
                <div class="ty-admin-user">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-blue-600 text-sm font-bold text-white"><?php echo e(strtoupper(substr($user?->name ?? 'T', 0, 1))); ?></span>
                    <div class="ty-admin-user-meta text-xs">
                        <p class="font-semibold text-slate-900"><?php echo e($user?->name ?? 'Traveler'); ?></p>
                        <p class="text-slate-500"><?php echo e($user?->roleLabel ?? 'Traveler'); ?></p>
                    </div>
                </div>
            </div>
            <div class="-mx-4 border-b border-slate-200 sm:-mx-6 lg:-mx-8"></div>
        </section>

        <section class="overflow-hidden rounded-2xl bg-[#155DFC] p-6 text-white md:p-7">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-medium text-white/85">Good morning</p>
                    <h1 class="mt-2 text-3xl font-bold leading-tight md:text-4xl"><?php echo e($firstName); ?></h1>
                    <p class="mt-4 text-base text-white/85 md:text-lg">
                        Ready to plan your next CALABARZON adventure?
                        <span class="font-semibold text-white">Travel style: <?php echo e($travelStyleLabel); ?></span>
                    </p>
                </div>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="<?php echo e(route('traveler.itineraries.create')); ?>"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#2452C8] transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70 focus-visible:ring-offset-2 focus-visible:ring-offset-[#155DFC]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                        Generate New Itinerary
                    </a>
                    <a href="<?php echo e(route('traveler.destinations.index')); ?>"
                       class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-transparent px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70 focus-visible:ring-offset-2 focus-visible:ring-offset-[#155DFC]">
                        Browse Destinations
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M8 10h8M8 14h5"></path>
                            <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['community_itineraries_shared'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Community itineraries shared</p>
                    </div>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['approved_destinations'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Approved destinations</p>
                    </div>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="7" r="3"></circle>
                            <path d="M3 20c0-3 2.5-5 6-5"></path>
                            <path d="m14 13 2 2 4-4"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="text-4xl font-bold leading-none text-slate-900"><?php echo e(number_format($stats['verified_travel_agencies'])); ?></p>
                        <p class="mt-1 text-sm text-slate-800">Verified travel agencies</p>
                    </div>
                </div>
            </article>
        </section>

        <section>
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-900 md:text-[1.75rem]">My Recent Itineraries</h2>
                <a href="<?php echo e(route('traveler.itineraries.index')); ?>" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">View all</a>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <?php $__empty_1 = true; $__currentLoopData = $recentItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $sourceLabel = match ($itinerary->source_type) {
                            'ai_generated' => 'Generated',
                            'community_submission' => 'Saved',
                            default => 'Saved',
                        };
                        $budgetMin = $itinerary->budget_min;
                        $budgetMax = $itinerary->budget_max;
                        $budgetText = ($budgetMin || $budgetMax)
                            ? 'Est. ₱' . number_format((int) ($budgetMin ?: 0)) . '-' . number_format((int) ($budgetMax ?: $budgetMin ?: 0))
                            : 'Est. Flexible budget';
                    ?>
                    <a href="<?php echo e(route('traveler.itineraries.show', $itinerary)); ?>"
                       class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-blue-200">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="line-clamp-2 pr-2 text-[1.35rem] font-bold leading-tight text-slate-900 md:text-[1.5rem]"><?php echo e($itinerary->title); ?></h3>
                            <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                <?php echo e($sourceLabel); ?>

                            </span>
                        </div>

                        <div class="mt-3 grid gap-1.5 text-[0.95rem] text-slate-600">
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path><circle cx="12" cy="11" r="2.5"></circle></svg>
                                <?php echo e($itinerary->destination_scope ?: 'CALABARZON'); ?>

                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                                <?php echo e($itinerary->total_days); ?> <?php echo e(\Illuminate\Support\Str::plural('day', (int) $itinerary->total_days)); ?>

                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M14.5 9a2.5 2.5 0 0 0-5 0c0 3.5 5 2 5 5a2.5 2.5 0 0 1-5 0"></path>
                                    <path d="M12 7v10"></path>
                                </svg>
                                <?php echo e($budgetText); ?>

                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 2v4M16 2v4"></path><rect x="3" y="6" width="18" height="15" rx="2"></rect></svg>
                                <?php echo e($itinerary->trip_start_date?->format('M j, Y') ?: 'Flexible date'); ?>

                            </p>
                        </div>

                        <span class="mt-3 inline-flex items-center gap-1 text-[1rem] font-semibold text-blue-600 transition group-hover:gap-2">
                            View Details
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 5 7 7-7 7"></path>
                            </svg>
                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-600 lg:col-span-2">
                        No itineraries yet. Generate your first itinerary to get personalized recommendations.
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-slate-900 md:text-2xl">Featured Destinations</h2>
                <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">Browse all</a>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <?php $__empty_1 = true; $__currentLoopData = $trendingDestinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $reviewsCount = (int) ($destination->reviews_count ?? 0);
                        $averageRating = $destination->reviews_avg_rating ? round((float) $destination->reviews_avg_rating, 1) : null;
                    ?>
                    <a href="<?php echo e(route('traveler.destinations.show', $destination)); ?>"
                       class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:border-blue-200">
                        <div class="relative h-44 overflow-hidden">
                            <img
                                src="<?php echo e(\App\Support\ImageCatalog::resolve($destination->cover_image_url, \App\Support\ImageCatalog::destination($destination->name, $destination->province))); ?>"
                                alt="<?php echo e($destination->name); ?>"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700">
                                <?php echo e(ucfirst($destination->category ?: 'Leisure')); ?>

                            </span>
                        </div>

                        <div class="space-y-2 p-4">
                            <h3 class="line-clamp-2 text-xl font-bold text-slate-900"><?php echo e($destination->name); ?></h3>
                            <p class="flex items-center gap-2 text-sm text-slate-600">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                                    <circle cx="12" cy="11" r="2.5"></circle>
                                </svg>
                                <?php echo e($destination->province); ?>

                            </p>
                            <p class="line-clamp-2 text-sm text-slate-600">
                                <?php echo e($destination->short_description ?: 'Discover scenic views, local culture, and unforgettable day adventures.'); ?>

                            </p>
                            <p class="flex items-center gap-1 text-sm font-semibold text-slate-700">
                                <svg class="h-4 w-4 text-amber-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 2.5 12.5 7l5 .7-3.6 3.5.9 5-4.8-2.5-4.8 2.5.9-5L2.5 7.7l5-.7L10 2.5Z"/>
                                </svg>
                                <?php echo e($averageRating ? number_format($averageRating, 1) : 'New'); ?>

                                <span class="font-normal text-slate-500">(<?php echo e($reviewsCount); ?>)</span>
                            </p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-600 md:col-span-2 xl:col-span-4">
                        No featured destinations yet.
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 p-6 md:p-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Community Spotlight</p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900 md:text-2xl">Explore itineraries crafted by fellow travelers</h2>
                    <p class="mt-2 text-base text-slate-600">Find inspiration and save community plans for your next trip.</p>
                </div>
                <a href="<?php echo e(route('traveler.community-itineraries.index')); ?>"
                   class="inline-flex shrink-0 items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                    Explore Community Plans
                </a>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\dashboard.blade.php ENDPATH**/ ?>