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
    <div x-data="{ confirming: false }" class="ty-page space-y-4">
        <a href="<?php echo e(route('traveler.community-itineraries.index')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">← Back to Community Itineraries</a>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <img src="<?php echo e(\App\Support\ImageCatalog::resolve($itinerary->cover_image_url, \App\Support\ImageCatalog::itinerary($itinerary->title, $itinerary->destination_scope))); ?>" alt="<?php echo e($itinerary->title); ?>" class="h-52 w-full object-cover">
            <div class="flex flex-wrap items-start justify-between gap-4 p-5">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900"><?php echo e($itinerary->title); ?></h1>
                    <div class="mt-2 flex flex-wrap gap-2 text-sm">
                        <span class="ty-chip">Author: <?php echo e($itinerary->user?->name ?? 'Traveler'); ?></span>
                        <span class="ty-chip">Location: <?php echo e($itinerary->destination_scope); ?></span>
                        <span class="ty-chip">Budget: Php <?php echo e(number_format((int) $itinerary->budget_min)); ?> - <?php echo e(number_format((int) $itinerary->budget_max)); ?></span>
                    </div>
                </div>
                <button @click="confirming = true" class="ty-btn-primary">Add to My Itineraries</button>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-2">
            <?php $__currentLoopData = $itinerary->days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $day->stops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <img src="<?php echo e(\App\Support\ImageCatalog::destination($stop->title, $itinerary->destination_scope)); ?>" alt="<?php echo e($stop->title); ?>" class="h-72 w-full object-cover">
                        <div class="bg-[#155DFC] p-3 text-white">
                            <p class="text-lg font-semibold"><?php echo e($stop->title); ?></p>
                            <p class="text-sm"><?php echo e($stop->start_time); ?> - <?php echo e($stop->end_time); ?></p>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div x-show="confirming" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-slate-900/25 p-4">
            <div class="w-full max-w-xl rounded-3xl border border-slate-300 bg-white p-8 text-center shadow-xl">
                <p class="text-2xl font-semibold text-slate-900">Add this itinerary to My Itineraries?</p>
                <p class="mt-2 text-sm text-slate-500">You can edit the copied itinerary after adding it.</p>
                <div class="mt-6 flex justify-center gap-6">
                    <form method="POST" action="<?php echo e(route('traveler.community-itineraries.save', $itinerary)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="ty-btn-primary">Add itinerary</button>
                    </form>
                    <button @click="confirming = false" class="ty-btn-secondary">Cancel</button>
                </div>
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

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\traveler\community-itineraries\show.blade.php ENDPATH**/ ?>