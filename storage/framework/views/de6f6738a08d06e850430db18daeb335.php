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
        $answers = $profile?->questionnaire_answers ?? [];
        $location = $answers['location'] ?? 'Laguna, Philippines';
        $travelStyle = ucwords(str_replace('_', ' ', (string) ($answers['travel_style'] ?? 'Balanced Mix')));
        $budgetPref = ucwords(str_replace('_', ' ', (string) ($profile?->budget_preference ?? 'Budget Friendly')));
        $pacePref = ucwords(str_replace('_', ' ', (string) ($profile?->travel_pace ?? 'Adventurous')));
        $interests = collect($profile?->activity_preferences ?? [])->filter()->values();
        $travelStyleOptions = collect(['Luxury & Comfort', 'Budget-Friendly', 'Balanced Mix', 'Adventurous']);
        $interestOptions = collect(['Beaches & Islands', 'Mountains & Hiking', 'Culture & Heritage', 'Food & Dining', 'Relaxation & Spa', 'Eco & Nature']);
        $normalizedInterests = $interests->map(fn ($value) => str_replace('&', 'and', strtolower(str_replace('_', ' ', (string) $value))))->values();
        $selectedInterestLabels = $interestOptions->filter(function ($interestOption) use ($normalizedInterests) {
            $needle = str_replace('&', 'and', strtolower($interestOption));
            return $normalizedInterests->contains($needle);
        })->values();
        $visibleInterests = $selectedInterestLabels->take(4);
        $extraInterestCount = max(0, $selectedInterestLabels->count() - $visibleInterests->count());
        $firstInitial = strtoupper(substr($user->name, 0, 1));
        $memberSince = $user->created_at->format('F j, Y');
    ?>

    <div class="ty-page space-y-4 pt-4 md:pt-5">
        <section class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">My Profile</h1>
                <p class="text-sm text-slate-600">Manage your account details and travel preferences.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('traveler.questionnaire.edit')); ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path>
                        <path d="M3 3v5h5"></path>
                    </svg>
                    Retake Questionnaire
                </a>
                <a href="<?php echo e(route('profile.edit')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-[#2452C8] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1E43A6]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4Z"></path>
                    </svg>
                    Edit Profile
                </a>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-[285px_minmax(0,1fr)]">
            <aside class="space-y-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 text-center">
                    <span class="mx-auto inline-flex h-20 w-20 items-center justify-center rounded-full border-2 border-indigo-200 bg-indigo-50 text-4xl font-bold text-[#2452C8]">
                        <?php echo e($firstInitial); ?>

                    </span>
                    <h2 class="mt-3 text-2xl font-bold text-slate-900"><?php echo e($user->name); ?></h2>
                    <p class="text-sm text-slate-500"><?php echo e($user->email); ?></p>
                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm text-slate-600">
                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z"></path>
                            <circle cx="12" cy="11" r="2.5"></circle>
                        </svg>
                        <?php echo e($location); ?>

                    </p>
                    <p class="mt-2 inline-flex rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold text-[#2452C8]">Traveler</p>
                    <p class="mt-2 text-sm text-slate-500">Member since <?php echo e($memberSince); ?></p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-slate-500">Activity</h3>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <div class="rounded-xl bg-slate-50 p-3 text-center">
                            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['trips']); ?></p>
                            <p class="text-xs text-slate-500">Itineraries</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3 text-center">
                            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['reviews']); ?></p>
                            <p class="text-xs text-slate-500">Reviews</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3 text-center">
                            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['submissions']); ?></p>
                            <p class="text-xs text-slate-500">Submissions</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3 text-center">
                            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['saved_plans'] ?? 0); ?></p>
                            <p class="text-xs text-slate-500">Saved Plans</p>
                        </div>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-slate-500">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        Account
                    </h3>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Change Password
                    </a>
                </article>
            </aside>

            <div class="space-y-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="text-lg font-bold text-slate-900">Personal Information</h3>
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        <div>
                            <p class="mb-1 text-sm font-semibold text-slate-700">Full Name</p>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700"><?php echo e($user->name); ?></div>
                        </div>
                        <div>
                            <p class="mb-1 text-sm font-semibold text-slate-700">Email Address</p>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700"><?php echo e($user->email); ?></div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="mb-1 text-sm font-semibold text-slate-700">Location</p>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700"><?php echo e($location); ?></div>
                    </div>
                </article>

                <div class="grid gap-3 lg:grid-cols-2">
                    <article class="rounded-2xl border border-slate-200 bg-white p-4">
                        <h3 class="text-lg font-bold text-slate-900">Travel Style</h3>
                        <div class="mt-3 grid gap-2">
                            <?php $__currentLoopData = $travelStyleOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $styleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $isPrimary = str_replace([' ', '&'], ['', 'and'], strtolower($styleOption)) === str_replace([' ', '&'], ['', 'and'], strtolower($travelStyle));
                                    $isPace = str_replace([' ', '&'], ['', 'and'], strtolower($styleOption)) === str_replace([' ', '&'], ['', 'and'], strtolower($pacePref));
                                    $isSelected = $isPrimary || $isPace;
                                ?>
                                <span class="rounded-xl border px-3 py-2 text-sm <?php echo e($isSelected ? 'border-[#2452C8] bg-blue-50 font-semibold text-[#2452C8]' : 'border-slate-200 bg-slate-50 text-slate-700'); ?>">
                                    <?php echo e($styleOption); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Budget preference: <?php echo e($budgetPref); ?></p>
                    </article>

                    <article class="rounded-2xl border border-slate-200 bg-white p-4">
                        <h3 class="text-lg font-bold text-slate-900">Travel Interests</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <?php $__empty_1 = true; $__currentLoopData = $visibleInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interestLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <span class="inline-flex rounded-full bg-[#2452C8] px-3 py-1 text-sm font-semibold text-white">
                                    <?php echo e($interestLabel); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm text-slate-600">No interests set yet</span>
                            <?php endif; ?>
                            <?php if($extraInterestCount > 0): ?>
                                <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm font-semibold text-slate-700">+<?php echo e($extraInterestCount); ?> more</span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 p-3">
                            <p class="text-sm font-semibold text-slate-700">Preference Snapshot</p>
                            <ul class="mt-1.5 space-y-1 text-sm text-slate-600">
                                <li>Primary style: <?php echo e($travelStyle); ?></li>
                                <li>Pace: <?php echo e($pacePref); ?></li>
                                <li>Interests selected: <?php echo e($selectedInterestLabels->count()); ?></li>
                            </ul>
                        </div>
                    </article>
                </div>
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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/traveler/profile/index.blade.php ENDPATH**/ ?>