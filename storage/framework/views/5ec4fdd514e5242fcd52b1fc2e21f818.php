<?php $__env->startSection('title', 'Event'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="d-flex align-items-center mb-4">
                <h2 class="fw-bold text-dark mb-0">EVENT</h2>
            </div>

            <div class="list-group list-group-flush border-top border-bottom border-dark">
                <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e($event->link); ?>" target="_blank" rel="noopener noreferrer" class="list-group-item list-group-item-action py-3 px-0 d-flex justify-content-between align-items-center border-bottom text-decoration-none">
                        <div>
                            <h6 class="fw-bold text-dark mb-1"><?php echo e($event->nama); ?></h6>
                            <small class="text-muted"><?php echo e($event->tanggal_event->format('Y.m.d')); ?></small>
                        </div>
                        <i class="bi bi-play-fill text-dark fs-5 ms-3"></i>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-4 text-center text-muted">No event announcements available.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/page/special.blade.php ENDPATH**/ ?>