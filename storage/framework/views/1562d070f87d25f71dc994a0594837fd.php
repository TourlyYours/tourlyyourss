<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans <?php echo e(auth()->check() && auth()->user()->isAdmin() ? 'ty-admin' : ''); ?> <?php echo e(auth()->check() && auth()->user()->isTravelAgency() ? 'ty-agency' : ''); ?> <?php echo e(auth()->check() && auth()->user()->isTraveler() ? 'ty-traveler' : ''); ?>">
        <div class="ty-shell">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="ty-main">
                <?php if(isset($header)): ?>
                    <header class="ty-topbar">
                        <div class="ty-topbar-inner">
                            <div class="w-full"><?php echo e($header); ?></div>
                            <?php if(! auth()->user()->isAdmin()): ?>
                                <div class="flex items-center gap-3">
                                    <div class="hidden text-sm text-slate-500 sm:block">
                                        <?php echo e(auth()->user()->name); ?> · <?php echo e(auth()->user()->roleLabel); ?>

                                    </div>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="ty-btn-secondary !rounded-lg !px-3 !py-2 !text-sm">
                                            Log Out
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </header>
                <?php endif; ?>

                <main>
                    <?php echo e($slot); ?>

                </main>
            </div>
        </div>
    </body>
</html>
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\layouts\app.blade.php ENDPATH**/ ?>