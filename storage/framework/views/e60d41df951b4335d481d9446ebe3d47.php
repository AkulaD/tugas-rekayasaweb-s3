<?php $__env->startSection('title', 'About'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-5">
    <div class="mb-5 fade-in-up">
        <h4 class="fw-bold" style="font-size: 2rem; color: rgb(65, 88, 194); letter-spacing: 2px;">ABOUT</h4>
        <p class="text-muted mt-3 mx-auto"><?php echo e($profile->about_tagline); ?></p>
    </div>
    <div class="col-lg-12">
        <div class="card border-0 rounded-4 overflow-hidden custom-hover-card">
            <div class="card-body p-4 p-md-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-sm-4 text-muted fw-semibold">Company Name</div>
                            <div class="col-sm-8 fw-bold fs-5"><?php echo e($profile->company_name); ?></div>
                        </div>
                        
                        <div class="row border-bottom pb-3 mb-3">
                            <div class="col-sm-4 text-muted fw-semibold pt-1">Address</div>
                            <div class="col-sm-8">
                                <div class="<?php echo e($profile->fourth_studio_address ? 'mb-3' : ''); ?>">
                                    <span class="fw-bold text-dark">Head Office:</span><br>
                                    <?php echo e($profile->head_office_address); ?>

                                </div>
                                <?php if($profile->fourth_studio_address): ?>
                                    <div>
                                        <span class="fw-bold text-dark">4th Studio:</span><br>
                                        <?php echo e($profile->fourth_studio_address); ?>

                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-sm-4 text-muted fw-semibold">Date of Foundation</div>
                            <div class="col-sm-8"><?php echo e($profile->foundation_date); ?></div>
                        </div>
                        
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-sm-4 text-muted fw-semibold">Capital</div>
                            <div class="col-sm-8"><?php echo e($profile->capital); ?></div>
                        </div>
                        
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-sm-4 text-muted fw-semibold">Capital Composition</div>
                            <div class="col-sm-8"><?php echo e($profile->capital_composition); ?></div>
                        </div>
                        
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-sm-4 text-muted fw-semibold">President</div>
                            <div class="col-sm-8 fw-bold"><?php echo e($profile->president); ?></div>
                        </div>
                        
                        <div class="row pt-2">
                            <div class="col-sm-4 text-muted fw-semibold pt-1">Associated Company</div>
                            <div class="col-sm-8">
                                <div class="d-flex flex-column gap-2">
                                    <?php $__empty_1 = true; $__currentLoopData = $profile->associated_companies ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <a href="<?php echo e($company['url'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold d-inline-flex align-items-center" style="color: rgb(65, 88, 194); transition: opacity 0.2s;">
                                            <span class="fs-4 me-2" style="line-height: 0;">›</span> <?php echo e($company['name'] ?? ''); ?>

                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/page/about.blade.php ENDPATH**/ ?>