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
            <h1 class="text-3xl font-bold text-slate-900">Agency Registration</h1>
            <p class="text-slate-500">Submit your documents for verification</p>
        </div>

        <?php if(session('status')): ?>
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('agency.registration.submit')); ?>" enctype="multipart/form-data" class="mt-6 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Business License</label>
                <input type="file" name="business_license" class="ty-input">
                <p class="mt-1 text-xs text-slate-400">PDF, JPG, PNG up to 10MB</p>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Agency Description</label>
                <textarea name="description" rows="4" class="ty-input" placeholder="Describe your agency and services..."><?php echo e(old('description', $agency?->description)); ?></textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Location</label>
                <input name="province" class="ty-input" value="<?php echo e(old('province', $agency?->province)); ?>" placeholder="e.g. Batangas City, Batangas" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Business Address</label>
                <input name="business_address" class="ty-input" value="<?php echo e(old('business_address', $agency?->business_address)); ?>" placeholder="Complete business address">
            </div>
            <div class="space-y-2">
                <label class="mb-1 block text-sm font-semibold text-slate-700">Contact Numbers / Links</label>
                <input name="contact_1" class="ty-input" value="<?php echo e(old('contact_1', $agency?->contact_link ?: $agency?->phone)); ?>" placeholder="e.g. facebook.com/agency or +63 9XX XXX XXXX" required>
                <input name="contact_2" class="ty-input" value="<?php echo e(old('contact_2', $agency?->instagram_url)); ?>" placeholder="Optional secondary link/number">
            </div>
            <button class="ty-btn-primary w-full">Submit for Verification</button>
        </form>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3">
            <?php echo csrf_field(); ?>
            <button type="submit" class="ty-btn-secondary w-full">Back to Login</button>
        </form>
    </div>
</body>
</html>


<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\agency\registration.blade.php ENDPATH**/ ?>