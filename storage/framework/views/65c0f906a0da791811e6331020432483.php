<nav x-data="{ open: false }">
    <aside class="ty-sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="ty-brand">
            <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'ty-brand-mark fill-current']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ty-brand-mark fill-current']); ?>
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
            <span class="ty-brand-text">TourlyYours</span>
        </a>

        <div class="mt-2 px-2 text-xs font-medium uppercase tracking-wide text-slate-400">
            <?php echo e(auth()->user()->isAdmin() ? 'Admin Panel' : auth()->user()->roleLabel); ?>

        </div>

        <div class="ty-nav">
            <?php if(! Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 13.5 12 5l9 8.5"></path>
                        <path d="M5 11.5V20h14v-8.5"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
            <?php endif; ?>

            <?php if(Auth::user()->isTraveler()): ?>
                <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.itineraries.create') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m12 3 1.9 4.6L18 9.5l-4.1 1.9L12 16l-1.9-4.6L6 9.5l4.1-1.9L12 3Z"></path>
                        <path d="m5 18 .9 2.1L8 21l-2.1.9L5 24l-.9-2.1L2 21l2.1-.9L5 18Z"></path>
                    </svg>
                    <span>AI Itinerary</span>
                </a>
                <a href="<?php echo e(route('traveler.itineraries.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.itineraries.index') || request()->routeIs('traveler.itineraries.show') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                        <path d="M8 7h8M8 11h8M8 15h5"></path>
                    </svg>
                    <span>My Itineraries</span>
                </a>
                <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.destinations.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                    <span>Destinations</span>
                </a>
                <a href="<?php echo e(route('traveler.community-itineraries.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.community-itineraries.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="8" cy="9" r="3"></circle>
                        <circle cx="16" cy="9" r="3"></circle>
                        <path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10"></path>
                    </svg>
                    <span>Community Itineraries</span>
                </a>
                <a href="<?php echo e(route('traveler.agencies.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.agencies.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                        <path d="M7 6V4h10v2M8 11h8M8 15h5"></path>
                    </svg>
                    <span>Travel Agencies</span>
                </a>
                <a href="<?php echo e(route('traveler.submission-status.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.submission-status.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="8"></circle>
                        <path d="M12 8v5l3 2"></path>
                    </svg>
                    <span>Submission Status</span>
                </a>
                <a href="<?php echo e(route('traveler.reviews.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.reviews.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 5h16v11H8l-4 4V5Z"></path>
                    </svg>
                    <span>My Reviews</span>
                </a>
                <a href="<?php echo e(route('traveler.profile')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('traveler.profile') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 20c1.8-4 5-6 8-6s6.2 2 8 6"></path>
                    </svg>
                    <span>Profile</span>
                </a>
            <?php endif; ?>

            <?php if(Auth::user()->isTravelAgency()): ?>
                <a href="<?php echo e(route('agency.packages.index')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('agency.packages.*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                        <path d="M8 7V5h8v2M7 12h10"></path>
                    </svg>
                    <span>Tour Packages</span>
                </a>
                <a href="<?php echo e(route('agency.profile')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('agency.profile*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 20c1.8-4 5-6 8-6s6.2 2 8 6"></path>
                    </svg>
                    <span>Profile</span>
                </a>
            <?php endif; ?>

            <?php if(Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="4" rx="1"></rect>
                        <rect x="14" y="10" width="7" height="11" rx="1"></rect>
                        <rect x="3" y="13" width="7" height="8" rx="1"></rect>
                    </svg>
                    <span>Dashboard Overview</span>
                </a>
                <a href="<?php echo e(route('admin.moderate-content')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('admin.moderate-content') ? 'ty-nav-link-active' : ((request()->routeIs('admin.moderation.*') || request()->routeIs('admin.agency-verification*')) ? 'ty-nav-link-parent-open' : '')); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3l8 4v6c0 5-3.5 7.8-8 9-4.5-1.2-8-4-8-9V7l8-4Z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Moderate Content</span>
                </a>
                <div class="ml-3 border-l border-slate-700 pl-3">
                    <a href="<?php echo e(route('admin.moderation.itineraries')); ?>" class="ty-nav-link ty-nav-link-sub <?php echo e(request()->routeIs('admin.moderation.itineraries*') ? 'ty-nav-link-sub-active' : ''); ?>">
                        <svg class="ty-nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                            <path d="M8 7h8M8 11h8M8 15h5"></path>
                        </svg>
                        <span>Itinerary Moderation</span>
                    </a>
                    <a href="<?php echo e(route('admin.moderation.destinations')); ?>" class="ty-nav-link ty-nav-link-sub <?php echo e(request()->routeIs('admin.moderation.destinations*') ? 'ty-nav-link-sub-active' : ''); ?>">
                        <svg class="ty-nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                        <span>Destination Moderation</span>
                    </a>
                    <a href="<?php echo e(route('admin.agency-verification')); ?>" class="ty-nav-link ty-nav-link-sub <?php echo e(request()->routeIs('admin.agency-verification*') ? 'ty-nav-link-sub-active' : ''); ?>">
                        <svg class="ty-nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                            <path d="M7 6V4h10v2M8 11h8M8 15h5"></path>
                        </svg>
                        <span>Agency Verification</span>
                    </a>
                </div>
                <a href="<?php echo e(route('admin.user-management')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('admin.user-management*') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="8" cy="9" r="3"></circle>
                        <circle cx="16" cy="9" r="3"></circle>
                        <path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10"></path>
                    </svg>
                    <span>User Management</span>
                </a>
                <a href="<?php echo e(route('admin.reports-logs')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('admin.reports-logs') ? 'ty-nav-link-active' : ''); ?>">
                    <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 3h9l5 5v13H6z"></path>
                        <path d="M15 3v5h5M9 13h6M9 17h6"></path>
                    </svg>
                    <span>Reports & Logs</span>
                </a>
            <?php endif; ?>

            <?php if(! Auth::user()->isTraveler() && ! Auth::user()->isTravelAgency() && ! Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(Auth::user()->isTravelAgency() ? route('agency.profile') : route('profile.edit')); ?>" class="ty-nav-link <?php echo e(request()->routeIs('profile.*') ? 'ty-nav-link-active' : ''); ?>">
                    Profile
                </a>
            <?php endif; ?>
        </div>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="pt-4">
            <?php echo csrf_field(); ?>
            <button type="submit" class="ty-nav-link w-full text-left">
                <svg class="ty-nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <path d="M16 17l5-5-5-5"></path>
                    <path d="M21 12H9"></path>
                </svg>
                <span>Log Out</span>
            </button>
        </form>
    </aside>

    <div class="border-b border-slate-200 bg-white md:hidden">
        <div class="flex h-14 items-center justify-between px-4">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'h-7 w-7 rounded-md object-cover']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-7 w-7 rounded-md object-cover']); ?>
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
                <span class="text-sm font-semibold text-slate-900">TourlyYours</span>
            </a>

            <button @click="open = !open" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm text-slate-700">
                Menu
            </button>
        </div>

        <div x-show="open" x-cloak class="space-y-1 border-t border-slate-200 px-3 py-3">
            <?php if(! Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">
                    Dashboard
                </a>
            <?php endif; ?>
            <?php if(Auth::user()->isTraveler()): ?>
                <a href="<?php echo e(route('traveler.itineraries.create')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.itineraries.create') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">AI Itinerary</a>
                <a href="<?php echo e(route('traveler.itineraries.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.itineraries.index') || request()->routeIs('traveler.itineraries.show') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">My Itineraries</a>
                <a href="<?php echo e(route('traveler.destinations.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.destinations.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Destinations</a>
                <a href="<?php echo e(route('traveler.community-itineraries.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.community-itineraries.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Community Itineraries</a>
                <a href="<?php echo e(route('traveler.agencies.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.agencies.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Travel Agencies</a>
                <a href="<?php echo e(route('traveler.submission-status.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.submission-status.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Submission Status</a>
                <a href="<?php echo e(route('traveler.reviews.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.reviews.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">My Reviews</a>
                <a href="<?php echo e(route('traveler.profile')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('traveler.profile') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Profile</a>
            <?php endif; ?>
            <?php if(Auth::user()->isTravelAgency()): ?>
                <a href="<?php echo e(route('agency.packages.index')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('agency.packages.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Tour Packages</a>
                <a href="<?php echo e(route('agency.profile')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('agency.profile*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Profile</a>
            <?php endif; ?>
            <?php if(Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Dashboard Overview</a>
                <a href="<?php echo e(route('admin.moderate-content')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.moderate-content') || request()->routeIs('admin.moderation.*') || request()->routeIs('admin.agency-verification*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Moderate Content</a>
                <div class="ml-3 border-l border-slate-300 pl-2">
                    <a href="<?php echo e(route('admin.moderation.itineraries')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.moderation.itineraries*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Itinerary Moderation</a>
                    <a href="<?php echo e(route('admin.moderation.destinations')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.moderation.destinations*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Destination Moderation</a>
                    <a href="<?php echo e(route('admin.agency-verification')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.agency-verification*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Agency Verification</a>
                </div>
                <a href="<?php echo e(route('admin.user-management')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.user-management*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">User Management</a>
                <a href="<?php echo e(route('admin.reports-logs')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('admin.reports-logs') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Reports & Logs</a>
            <?php endif; ?>
            <?php if(! Auth::user()->isTraveler() && ! Auth::user()->isTravelAgency() && ! Auth::user()->isAdmin()): ?>
                <a href="<?php echo e(Auth::user()->isTravelAgency() ? route('agency.profile') : route('profile.edit')); ?>" class="block rounded-md px-3 py-2 text-sm <?php echo e(request()->routeIs('profile.*') ? 'bg-[#155DFC] text-white' : 'text-slate-700'); ?>">Profile</a>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="block w-full rounded-md px-3 py-2 text-left text-sm text-slate-700">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>

<?php /**PATH C:\VSCODE\tourlyyours\laravel\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>