<?php $__env->startSection('title', 'Company Profile'); ?>
<?php $__env->startSection('page-title', 'Company Profile Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Company Profile & Banners</h4>
        <p class="text-muted small mb-0">Manage studio information for the About page and hero slide banners on the Home page.</p>
    </div>
    <div>
        <a href="<?php echo e(url('/about')); ?>" target="_blank" class="btn btn-outline-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-eye"></i>
            <span>Preview About Page</span>
        </a>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 small" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div><?php echo e(session('success')); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger py-2 small">
        <ul class="mb-0 ps-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?php echo e(route('admin.profile.update')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h6 class="mb-0 fw-bold text-dark">About & Studio Details</h6>
        </div>
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label small fw-semibold">About Tagline</label>
                <textarea name="about_tagline" rows="2" class="form-control" required><?php echo e(old('about_tagline', $profile->about_tagline)); ?></textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Company Name</label>
                    <input type="text" name="company_name" class="form-control" value="<?php echo e(old('company_name', $profile->company_name)); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">President</label>
                    <input type="text" name="president" class="form-control" value="<?php echo e(old('president', $profile->president)); ?>" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Date of Foundation</label>
                    <input type="text" name="foundation_date" class="form-control" value="<?php echo e(old('foundation_date', $profile->foundation_date)); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Capital</label>
                    <input type="text" name="capital" class="form-control" value="<?php echo e(old('capital', $profile->capital)); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Capital Composition</label>
                    <input type="text" name="capital_composition" class="form-control" value="<?php echo e(old('capital_composition', $profile->capital_composition)); ?>" required>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Head Office Address</label>
                    <textarea name="head_office_address" rows="2" class="form-control" required><?php echo e(old('head_office_address', $profile->head_office_address)); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">4th Studio Address</label>
                    <textarea name="fourth_studio_address" rows="2" class="form-control"><?php echo e(old('fourth_studio_address', $profile->fourth_studio_address)); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold text-dark">Associated Companies</h6>
                <small class="text-muted">Manage affiliated studio and partner links displayed on the About page.</small>
            </div>
            <button type="button" id="addAssociatedBtn" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i>
                <span>Add Company</span>
            </button>
        </div>
        <div class="card-body p-4">
            <div id="associatedCompaniesContainer" class="d-flex flex-column gap-2">
                <?php
                    $companies = old('associated_names')
                        ? collect(old('associated_names'))->map(function ($name, $idx) {
                            return [
                                'name' => $name,
                                'url' => old('associated_urls.' . $idx, ''),
                            ];
                        })->toArray()
                        : ($profile->associated_companies ?? []);
                ?>

                <?php $__empty_1 = true; $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="row g-2 align-items-center associated-row">
                        <div class="col-md-5">
                            <input type="text" name="associated_names[]" class="form-control form-control-sm" value="<?php echo e($company['name'] ?? ''); ?>" placeholder="Company Name">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="associated_urls[]" class="form-control form-control-sm" value="<?php echo e($company['url'] ?? ''); ?>" placeholder="Website URL (https://...)">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-associated-btn" title="Remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="row g-2 align-items-center associated-row">
                        <div class="col-md-5">
                            <input type="text" name="associated_names[]" class="form-control form-control-sm" placeholder="Company Name">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="associated_urls[]" class="form-control form-control-sm" placeholder="Website URL (https://...)">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-associated-btn" title="Remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h6 class="mb-0 fw-bold text-dark">Home Hero Text & Slide Banners</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Hero Banner Title</label>
                    <input type="text" name="banner_title" class="form-control" value="<?php echo e(old('banner_title', $profile->banner_title)); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Hero Banner Subtitle</label>
                    <input type="text" name="banner_subtitle" class="form-control" value="<?php echo e(old('banner_subtitle', $profile->banner_subtitle)); ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Hero Banner Description</label>
                <textarea name="banner_description" rows="2" class="form-control" required><?php echo e(old('banner_description', $profile->banner_description)); ?></textarea>
            </div>

            <div class="row g-3">
                <?php $__currentLoopData = [1, 2, 3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $titleField = 'slide_' . $num . '_title';
                        $imageField = 'slide_' . $num . '_image';
                        $currentImage = $profile->$imageField
                            ? (str_starts_with($profile->$imageField, 'http')
                                ? $profile->$imageField
                                : asset('images/' . basename($profile->$imageField)))
                            : '';
                    ?>
                    <div class="col-12 col-lg-4">
                        <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                            <div class="fw-semibold small text-primary mb-2">Banner Slide <?php echo e($num); ?></div>
                            <div class="mb-3">
                                <img id="preview_<?php echo e($imageField); ?>" src="<?php echo e($currentImage); ?>" alt="Banner <?php echo e($num); ?>" class="rounded border w-100" style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Slide <?php echo e($num); ?> Title</label>
                                <input type="text" name="<?php echo e($titleField); ?>" class="form-control form-control-sm" value="<?php echo e(old($titleField, $profile->$titleField)); ?>" required>
                            </div>
                            <div>
                                <label class="form-label small fw-semibold">Replace Image (Max. 2MB)</label>
                                <input
                                    type="file"
                                    name="<?php echo e($imageField); ?>"
                                    class="form-control form-control-sm banner-file-input"
                                    data-preview="preview_<?php echo e($imageField); ?>"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-a1 px-4 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-check-lg"></i>
            <span>Save Company Profile</span>
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('associatedCompaniesContainer');
    const addBtn = document.getElementById('addAssociatedBtn');

    addBtn.addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center associated-row';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="associated_names[]" class="form-control form-control-sm" placeholder="Company Name">
            </div>
            <div class="col-md-6">
                <input type="text" name="associated_urls[]" class="form-control form-control-sm" placeholder="Website URL (https://...)">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-associated-btn" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(row);
    });

    container.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-associated-btn');
        if (removeBtn) {
            const rows = container.querySelectorAll('.associated-row');
            if (rows.length > 1) {
                removeBtn.closest('.associated-row').remove();
            } else {
                removeBtn.closest('.associated-row').querySelectorAll('input').forEach(input => input.value = '');
            }
        }
    });

    document.querySelectorAll('.banner-file-input').forEach(input => {
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            const preview = document.getElementById(this.dataset.preview);
            if (file && preview) {
                preview.src = URL.createObjectURL(file);
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/page/profile.blade.php ENDPATH**/ ?>