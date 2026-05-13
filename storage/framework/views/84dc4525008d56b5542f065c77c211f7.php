<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-100 p-6 font-sans">
    <div class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-6">
        <div class="text-center">
            <div class="mb-3 inline-flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'h-8 w-8 rounded-md object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-8 w-8 rounded-md object-cover']); ?>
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
                <span class="text-2xl font-bold text-slate-900">TourlyYours</span>
            </div>
            <div class="mx-auto mb-3 inline-flex h-16 w-16 items-center justify-center rounded-full bg-[#155DFC]/15 text-3xl">🕒</div>
            <h1 class="text-4xl font-bold text-slate-900"><?php echo e($agency?->verification_status === 'approved' ? 'Agency Verified' : 'Verification Pending'); ?></h1>
            <p class="text-slate-500">
                <?php echo e($agency?->verification_status === 'approved' ? 'Your agency is approved and can publish packages' : 'Your agency application is being reviewed'); ?>

            </p>
        </div>

        <div class="mt-5 rounded-xl border border-[#155DFC]/20 bg-[#155DFC]/10 p-4">
            <p class="font-semibold text-[#155DFC]">ⓘ What happens next?</p>
            <ul class="mt-2 space-y-1 text-sm text-[#155DFC]">
                <li>• Our team will review your submitted documents</li>
                <li>• We'll verify your business credentials</li>
                <li>• You'll receive an email within 2-3 business days</li>
                <li>• Once approved, you can create tour packages</li>
            </ul>
        </div>

        <div class="mt-4 space-y-2">
            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="font-semibold text-slate-900">Business License</p>
                    <p class="text-sm text-slate-500">Submitted <?php echo e(optional($agency?->verification_submitted_at)->format('M d, Y') ?? optional($agency?->updated_at)->format('M d, Y')); ?></p>
                </div>
                <span class="rounded-full bg-[#155DFC]/15 px-3 py-1 text-xs font-semibold text-[#155DFC]"><?php echo e($agency?->verification_status === 'approved' ? 'Verified' : 'Under Review'); ?></span>
            </div>
            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="font-semibold text-slate-900">Contact Information</p>
                    <p class="text-sm text-slate-500">Submitted <?php echo e(optional($agency?->verification_submitted_at)->format('M d, Y') ?? optional($agency?->updated_at)->format('M d, Y')); ?></p>
                </div>
                <span class="rounded-full bg-[#155DFC]/15 px-3 py-1 text-xs font-semibold text-[#155DFC]"><?php echo e($agency?->verification_status === 'approved' ? 'Verified' : 'Under Review'); ?></span>
            </div>
        </div>

        <div class="mt-6">
            <?php if($agency?->verification_status === 'approved'): ?>
                <a href="<?php echo e(route('agency.dashboard')); ?>" class="ty-btn-primary w-full">Go to Dashboard</a>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="ty-btn-secondary w-full">Back to Login</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>


<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\agency\verifying.blade.php ENDPATH**/ ?>