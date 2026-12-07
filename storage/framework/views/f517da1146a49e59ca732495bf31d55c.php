<aside class="admin-sidebar d-none d-lg-flex flex-column justify-content-between p-3">
    <div>
        <div class="sidebar-brand my-2 mb-4">
            <div class="sidebar-brand-title fs-5">A-1 PICTURES</div>
            <div class="text-muted small">Admin Panel</div>
        </div>

        <nav class="nav flex-column sidebar-nav gap-1">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.projects.*') ? 'active' : ''); ?>">
                <i class="bi bi-collection-play"></i>
                <span>Projects</span>
            </a>
            <a href="<?php echo e(route('admin.events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.events.*') ? 'active' : ''); ?>">
                <i class="bi bi-calendar-event"></i>
                <span>Events & News</span>
            </a>
            <a href="<?php echo e(route('admin.profile.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.profile.*') ? 'active' : ''); ?>">
                <i class="bi bi-building"></i>
                <span>Company Profile</span>
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </nav>
    </div>

    <div class="pt-3 border-top">
        <div class="px-2 mb-3">
            <div class="small fw-semibold text-dark text-truncate"><?php echo e(session('admin_name')); ?></div>
            <div class="small text-muted text-truncate"><?php echo e(session('admin_email')); ?></div>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <div class="sidebar-brand">
            <div class="sidebar-brand-title fs-5">A-1 PICTURES</div>
            <div class="text-muted small">Admin Panel</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <nav class="nav flex-column sidebar-nav gap-1">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.projects.*') ? 'active' : ''); ?>">
                <i class="bi bi-collection-play"></i>
                <span>Projects</span>
            </a>
            <a href="<?php echo e(route('admin.events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.events.*') ? 'active' : ''); ?>">
                <i class="bi bi-calendar-event"></i>
                <span>Events & News</span>
            </a>
            <a href="<?php echo e(route('admin.profile.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.profile.*') ? 'active' : ''); ?>">
                <i class="bi bi-building"></i>
                <span>Company Profile</span>
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </nav>

        <div class="pt-3 border-top">
            <div class="px-2 mb-3">
                <div class="small fw-semibold text-dark"><?php echo e(session('admin_name')); ?></div>
                <div class="small text-muted"><?php echo e(session('admin_email')); ?></div>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>