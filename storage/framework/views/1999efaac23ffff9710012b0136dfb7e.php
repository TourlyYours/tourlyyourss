<?php ($admin = auth()->user()); ?>
<div class="ty-admin-head">
    <div class="ty-admin-search-wrap">
        <svg class="h-4 w-4 text-slate-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-3.5-3.5"></path>
        </svg>
        <input class="ty-input" placeholder="<?php echo e($placeholder ?? 'Search admin records...'); ?>">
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
        <span class="grid h-9 w-9 place-items-center rounded-full bg-blue-600 text-sm font-bold text-white"><?php echo e(strtoupper(substr($admin?->name ?? 'A', 0, 1))); ?></span>
        <div class="ty-admin-user-meta text-xs">
            <p class="font-semibold text-slate-900"><?php echo e($admin?->name ?? 'Administrator'); ?></p>
            <p class="text-slate-500"><?php echo e($admin?->roleLabel ?? 'Admin'); ?></p>
        </div>
    </div>
</div>
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\partials\topbar.blade.php ENDPATH**/ ?>