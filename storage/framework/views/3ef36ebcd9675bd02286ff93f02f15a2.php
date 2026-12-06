<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - A-1 Pictures</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <div class="admin-wrapper">
        <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="admin-main">
            <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h6 class="mb-0 fw-bold text-dark"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h6>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none sm-inline">
                        <i class="bi bi-person-circle me-1"></i><?php echo e(session('admin_name')); ?>

                    </span>
                    <a href="<?php echo e(url('/')); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i>View Website
                    </a>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
</body>
</html><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>