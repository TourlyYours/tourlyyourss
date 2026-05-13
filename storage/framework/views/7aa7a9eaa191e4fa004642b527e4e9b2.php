<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&family=plus-jakarta-sans:600,700,800&display=swap" rel="stylesheet" />

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen overflow-y-scroll bg-slate-100 text-slate-900 antialiased" style="font-family: 'Manrope', 'Segoe UI', sans-serif;">
        <div class="min-h-screen lg:grid lg:grid-cols-[1.12fr_1fr]">
            <aside class="relative hidden overflow-hidden lg:flex lg:flex-col lg:justify-between">
                <img src="<?php echo e(asset('images/locations/beach.jpg')); ?>" alt="CALABARZON coastline" class="absolute inset-0 h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-b from-[#0A2D82]/55 via-[#1149CB]/40 to-[#071A4F]/55"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,rgba(21,93,252,.45),transparent_55%),radial-gradient(circle_at_75%_10%,rgba(56,126,255,.33),transparent_45%)]"></div>

                <div class="relative z-10 p-10 xl:p-14">
                    <div class="inline-flex items-center gap-2 rounded-2xl border border-white/25 bg-white/15 px-3 py-2 text-sm font-semibold tracking-tight text-white backdrop-blur-sm">
                        <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'h-6 w-6 rounded-md object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6 rounded-md object-cover']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $attributes = $__attributesOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $component = $__componentOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__componentOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
                        TourlyYours
                    </div>
                </div>

                <div class="relative z-10 p-10 xl:p-14">
                    <h1 class="max-w-lg text-5xl font-extrabold leading-tight tracking-tight text-white" style="font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;">Discover CALABARZON</h1>
                    <p class="mt-4 max-w-lg text-2xl leading-relaxed text-blue-100/95">
                        AI-powered itineraries, community-driven destinations, and trusted travel agencies in one platform.
                    </p>
                    <div class="mt-10 flex max-w-xl flex-wrap gap-x-8 gap-y-4 text-white">
                        <div>
                            <p class="text-4xl font-extrabold leading-none">500+</p>
                            <p class="mt-1 text-base font-medium text-blue-100">Destinations</p>
                        </div>
                        <div>
                            <p class="text-4xl font-extrabold leading-none">12K+</p>
                            <p class="mt-1 text-base font-medium text-blue-100">Travelers</p>
                        </div>
                        <div>
                            <p class="text-4xl font-extrabold leading-none">45</p>
                            <p class="mt-1 text-base font-medium text-blue-100">Agencies</p>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="flex min-h-screen items-center justify-center bg-slate-50 px-6 <?php echo e(request()->routeIs('register') ? 'py-6 sm:py-7' : 'py-10'); ?> sm:px-10">
                <div class="w-full max-w-[27rem] rounded-[2rem] border border-slate-200/80 bg-white px-7 <?php echo e(request()->routeIs('register') ? 'py-7 sm:py-8' : 'py-8 sm:py-11'); ?> shadow-[0_30px_70px_rgba(15,23,42,0.12)] sm:px-10">
                    <div class="mb-7 flex items-center gap-3 lg:mb-8">
                        <div class="grid h-11 w-11 place-items-center rounded-xl shadow-[0_10px_24px_rgba(21,93,252,0.25)]">
                            <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'h-11 w-11 rounded-xl object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-11 w-11 rounded-xl object-cover']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $attributes = $__attributesOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $component = $__componentOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__componentOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
                        </div>
                        <span class="text-[1.65rem] font-extrabold tracking-tight text-[#155DFC]" style="font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;">TourlyYours</span>
                    </div>
                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
    </body>
</html>
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/layouts/guest.blade.php ENDPATH**/ ?>