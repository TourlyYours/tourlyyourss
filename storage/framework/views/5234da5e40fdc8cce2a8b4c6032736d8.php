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
     <?php $__env->slot('header', null, []); ?> 
        <?php echo $__env->make('admin.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
     <?php $__env->endSlot(); ?>

    <div class="ty-page space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="ty-page-title !text-xl md:!text-2xl">User Management</h1>
                <p class="ty-page-subtitle !text-xs md:!text-sm">Manage travelers, agencies, and admin accounts</p>
            </div>
            <form method="GET" action="<?php echo e(route('admin.user-management')); ?>" class="flex gap-2">
                <input name="q" type="hidden" value="<?php echo e($q); ?>">
                <select name="role" class="ty-input max-w-[140px]">
                    <?php $__currentLoopData = ['all', 'traveler', 'travel_agency', 'admin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($role); ?>" <?php if($selectedRole === $role): echo 'selected'; endif; ?>><?php echo e($role === 'all' ? 'All Roles' : ucwords(str_replace('_', ' ', $role))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="status" class="ty-input max-w-[140px]">
                    <?php $__currentLoopData = ['all', 'active', 'pending', 'suspended']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state); ?>" <?php if($selectedStatus === $state): echo 'selected'; endif; ?>><?php echo e($state === 'all' ? 'All Status' : ucfirst($state)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="ty-btn-secondary">Apply</button>
            </form>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 p-4">
                <form method="GET" action="<?php echo e(route('admin.user-management')); ?>">
                    <input type="hidden" name="role" value="<?php echo e($selectedRole); ?>">
                    <input type="hidden" name="status" value="<?php echo e($selectedStatus); ?>">
                    <input name="q" value="<?php echo e($q); ?>" class="ty-input max-w-md" placeholder="Search users by name or email...">
                </form>
            </div>
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">User</th>
                        <th class="px-4 py-3 font-semibold">Role</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Registered</th>
                        <th class="px-4 py-3 font-semibold">Activity</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($statusClass = $user->account_status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($user->account_status === 'suspended' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900"><?php echo e($user->name); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($user->email); ?></p>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?php echo e(ucwords(str_replace('_', ' ', $user->role->value))); ?></span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($statusClass); ?>"><?php echo e(ucfirst($user->account_status)); ?></span></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($user->created_at->format('M d, Y')); ?></td>
                            <td class="px-4 py-3 text-slate-600"><?php echo e($user->isTraveler() ? $user->itineraries()->count().' trips' : ($user->isTravelAgency() ? optional($user->agencyProfile)->packages()->count().' packages' : 'Admin activity')); ?></td>
                            <td class="px-4 py-3">
                                <form method="POST" action="<?php echo e(route('admin.user-management.update-status', $user)); ?>" class="flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="account_status" value="<?php echo e($user->account_status === 'suspended' ? 'active' : 'suspended'); ?>">
                                    <button class="text-sm font-semibold <?php echo e($user->account_status === 'suspended' ? 'text-emerald-600' : 'text-rose-600'); ?>">
                                        <?php echo e($user->account_status === 'suspended' ? 'Activate' : 'Suspend'); ?>

                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-4 py-6 text-slate-500">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Showing <?php echo e($users->firstItem() ?? 0); ?>-<?php echo e($users->lastItem() ?? 0); ?> of <?php echo e($users->total()); ?> users</span>
                <?php echo e($users->links()); ?>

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
<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views\admin\user-management.blade.php ENDPATH**/ ?>