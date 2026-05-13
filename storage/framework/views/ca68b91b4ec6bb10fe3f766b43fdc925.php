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
        <div>
            <h1 class="ty-page-title">My Profile</h1>
            <p class="ty-page-subtitle">Manage your profile</p>
        </div>

        <section class="ty-card">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="grid h-16 w-16 place-items-center rounded-full bg-[#155DFC] text-2xl font-bold text-white">
                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?><?php echo e(strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1))); ?>

                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900"><?php echo e($user->name); ?></h2>
                        <p class="text-slate-500"><?php echo e($user->email); ?></p>
                        <p class="text-slate-500">Member since <?php echo e($user->created_at->format('Y')); ?></p>
                    </div>
                </div>
                <a href="<?php echo e(route('profile.edit')); ?>" class="ty-btn-secondary">✎ Edit</a>
            </div>
            <p class="mt-2 text-slate-500">📍 <?php echo e($profile?->questionnaire_answers['location'] ?? 'Manila, Philippines'); ?> &nbsp; ☎ <?php echo e($profile?->questionnaire_answers['phone'] ?? '+63 9*********'); ?></p>
        </section>

        <section class="ty-card">
            <div class="mb-2 flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900">Travel Preferences</h3>
                <a href="<?php echo e(route('traveler.questionnaire.edit')); ?>" class="text-sm font-semibold text-[#155DFC]">Update travel preferences</a>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php $__currentLoopData = ($profile?->activity_preferences ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="rounded-full bg-[#155DFC]/10 px-3 py-1 text-sm font-semibold text-[#155DFC]"><?php echo e(ucwords(str_replace('_', ' ', $pref))); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="ty-card text-center">
                <p class="ty-stat-number"><?php echo e($stats['trips']); ?></p>
                <p class="text-slate-500">Trips Planned</p>
            </article>
            <article class="ty-card text-center">
                <p class="ty-stat-number text-[#155DFC]"><?php echo e($stats['submissions']); ?></p>
                <p class="text-slate-500">Submitted Locations</p>
            </article>
            <article class="ty-card text-center">
                <p class="ty-stat-number text-[#155DFC]"><?php echo e($stats['reviews']); ?></p>
                <p class="text-slate-500">My Reviews</p>
            </article>
        </section>

        <section class="ty-card">
            <h3 class="text-xl font-bold text-slate-900">Account Settings</h3>
            <div class="mt-4 space-y-3">
                <a href="<?php echo e(route('profile.edit')); ?>" class="block rounded-xl border border-slate-200 p-3">
                    <p class="font-semibold text-slate-900">Privacy Settings</p>
                    <p class="text-sm text-slate-500">Manage your privacy preferences</p>
                </a>
                <a href="<?php echo e(route('profile.edit')); ?>" class="block rounded-xl border border-slate-200 p-3">
                    <p class="font-semibold text-slate-900">Notification Preferences</p>
                    <p class="text-sm text-slate-500">Choose what notifications you receive</p>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\profile\index.blade.php ENDPATH**/ ?>