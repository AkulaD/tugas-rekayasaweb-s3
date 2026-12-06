<?php $__env->startSection('title', 'Manage Projects'); ?>
<?php $__env->startSection('page-title', 'Projects Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Projects Data</h4>
        <p class="text-muted small mb-0">Catalog list of anime and A-1 Pictures productions.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a
            id="downloadPdfBtn"
            href="<?php echo e(route('admin.projects.pdf', request()->query())); ?>"
            target="_blank"
            class="btn btn-outline-danger btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
        >
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Download PDF</span>
        </a>
        <button
            type="button"
            class="btn btn-a1 btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#addProjectModal"
        >
            <i class="bi bi-plus-lg"></i>
            <span>Add Project</span>
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 small" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div><?php echo e(session('success')); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        id="searchInput"
                        class="form-control"
                        value="<?php echo e(request('search')); ?>"
                        placeholder="Search anime title..."
                    >
                </div>
            </div>
            <div class="col-md-3">
                <select id="tipeFilter" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <?php $__currentLoopData = $tipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tipe); ?>" <?php echo e(request('tipe') === $tipe ? 'selected' : ''); ?>>
                            <?php echo e($tipe); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="musimFilter" class="form-select form-select-sm">
                    <option value="">All Seasons</option>
                    <?php $__currentLoopData = ['Winter', 'Spring', 'Summer', 'Fall']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $musim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($musim); ?>" <?php echo e(request('musim') === $musim ? 'selected' : ''); ?>>
                            <?php echo e($musim); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-1 text-end">
                <button type="button" id="resetFilterBtn" class="btn btn-outline-secondary btn-sm w-100" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="projects-table-container">
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 55px;">No</th>
                        <th style="width: 75px;">Poster</th>
                        <th>Anime Title</th>
                        <th>Genre</th>
                        <th>Release Season</th>
                        <th>Release Date</th>
                        <th>Episodes</th>
                        <th>Type</th>
                        <th class="text-end pe-4" style="width: 175px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $posterUrl = $project->nama_file_gambar
                                ? (str_starts_with($project->nama_file_gambar, 'http')
                                    ? $project->nama_file_gambar
                                    : asset('images/' . basename($project->nama_file_gambar)))
                                : null;
                        ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <?php echo e(method_exists($projects, 'firstItem') ? $projects->firstItem() + $index : $loop->iteration); ?>

                            </td>
                            <td>
                                <?php if($posterUrl): ?>
                                    <img
                                        src="<?php echo e($posterUrl); ?>"
                                        alt="<?php echo e($project->judul_anime); ?>"
                                        class="rounded border"
                                        style="width: 46px; height: 62px; object-fit: cover;"
                                    >
                                <?php else: ?>
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 46px; height: 62px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo e($project->judul_anime); ?></div>
                                <div class="text-muted small"><?php echo e($project->sutradara); ?> &bull; <?php echo e($project->sumber_adaptasi); ?></div>
                            </td>
                            <td class="text-muted"><?php echo e($project->genre_utama); ?></td>
                            <td class="text-muted"><?php echo e($project->musim_rilis); ?></td>
                            <td class="text-muted"><?php echo e($project->tahun_rilis ? $project->tahun_rilis->format('d-m-Y') : '-'); ?></td>
                            <td class="text-muted"><?php echo e($project->jumlah_episode); ?> Eps</td>
                            <td>
                                <span class="badge text-bg-primary"><?php echo e($project->tipe); ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1 btn-edit-project"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editProjectModal"
                                        data-url="<?php echo e(route('admin.projects.update', $project->id)); ?>"
                                        data-judul="<?php echo e($project->judul_anime); ?>"
                                        data-tipe="<?php echo e($project->tipe); ?>"
                                        data-tahun="<?php echo e($project->tahun_rilis ? $project->tahun_rilis->format('Y-m-d') : ''); ?>"
                                        data-genre="<?php echo e($project->genre_utama); ?>"
                                        data-sumber="<?php echo e($project->sumber_adaptasi); ?>"
                                        data-sutradara="<?php echo e($project->sutradara); ?>"
                                        data-episode="<?php echo e($project->jumlah_episode); ?>"
                                        data-musim="<?php echo e($project->musim_rilis); ?>"
                                        data-poster="<?php echo e($posterUrl ?? ''); ?>"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1 btn-delete-project"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteProjectModal"
                                        data-url="<?php echo e(route('admin.projects.destroy', $project->id)); ?>"
                                        data-judul="<?php echo e($project->judul_anime); ?>"
                                    >
                                        <i class="bi bi-trash"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No project data matches your search.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($projects, 'hasPages') && $projects->hasPages()): ?>
            <div class="card-footer bg-white py-3 px-4">
                <?php echo e($projects->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="addProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Add New Project</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.projects.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_form_mode" value="create">
                <div class="modal-body">
                    <?php if($errors->any() && old('_form_mode') === 'create'): ?>
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Anime Title</label>
                        <input
                            type="text"
                            name="judul_anime"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'create' ? old('judul_anime') : ''); ?>"
                            placeholder="Example: 86 EIGHTY-SIX"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Production Type</label>
                            <select name="tipe" class="form-select" required>
                                <option value="">Select Type</option>
                                <?php $__currentLoopData = ['TV Series', 'Movie', 'Promo Video', 'OVA', 'Special']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsiTipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($opsiTipe); ?>"
                                        <?php echo e(old('_form_mode') === 'create' && old('tipe') === $opsiTipe ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($opsiTipe); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Release Season</label>
                            <select name="musim_rilis" id="addMusimSelect" class="form-select" required>
                                <option value="">Select Season</option>
                                <?php $__currentLoopData = ['Winter', 'Spring', 'Summer', 'Fall']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsiMusim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($opsiMusim); ?>"
                                        <?php echo e(old('_form_mode') === 'create' && old('musim_rilis') === $opsiMusim ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($opsiMusim); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-text small" id="addSeasonPreview">Saved format: -</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Release Date (dd-mm-yyyy)</label>
                            <input
                                type="date"
                                name="tahun_rilis"
                                id="addTahunInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('tahun_rilis') : date('Y-m-d')); ?>"
                                min="1990-01-01"
                                max="2099-12-31"
                                required
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Main Genre</label>
                            <input
                                type="text"
                                name="genre_utama"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('genre_utama') : ''); ?>"
                                placeholder="Example: Action, Mecha, Drama"
                                required
                            >
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Adaptation Source</label>
                            <input
                                type="text"
                                name="sumber_adaptasi"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('sumber_adaptasi') : ''); ?>"
                                placeholder="Example: Light Novel / Manga / Original"
                                required
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Director</label>
                            <input
                                type="text"
                                name="sutradara"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('sutradara') : ''); ?>"
                                placeholder="Example: Toshimasa Ishii"
                                required
                            >
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Episode Count</label>
                            <input
                                type="number"
                                name="jumlah_episode"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('jumlah_episode') : 12); ?>"
                                min="1"
                                max="5000"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Upload Poster (JPG, PNG, WEBP, Max. 2MB)</label>
                        <input
                            type="file"
                            name="nama_file_gambar"
                            id="addPosterInput"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >
                        <div id="addPosterPreviewWrap" class="mt-2 d-none">
                            <img id="addPosterPreview" src="" alt="Poster Preview" class="rounded border" style="height: 110px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-a1 btn-sm px-3">Save Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Edit Project Data</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProjectForm" action="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_url') : ''); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_url" id="editUrlInput" value="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_url') : ''); ?>">
                <input type="hidden" name="_edit_poster" id="editCurrentPosterInput" value="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_poster') : ''); ?>">

                <div class="modal-body">
                    <?php if($errors->any() && old('_form_mode') === 'edit'): ?>
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Anime Title</label>
                        <input
                            type="text"
                            name="judul_anime"
                            id="editJudulInput"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'edit' ? old('judul_anime') : ''); ?>"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Production Type</label>
                            <select name="tipe" id="editTipeInput" class="form-select" required>
                                <option value="">Select Type</option>
                                <?php $__currentLoopData = ['TV Series', 'Movie', 'Promo Video', 'OVA', 'Special']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsiTipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($opsiTipe); ?>"
                                        <?php echo e(old('_form_mode') === 'edit' && old('tipe') === $opsiTipe ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($opsiTipe); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Release Season</label>
                            <select name="musim_rilis" id="editMusimInput" class="form-select" required>
                                <option value="">Select Season</option>
                                <?php $__currentLoopData = ['Winter', 'Spring', 'Summer', 'Fall']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsiMusim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($opsiMusim); ?>"
                                        <?php echo e(old('_form_mode') === 'edit' && old('musim_rilis') === $opsiMusim ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($opsiMusim); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-text small" id="editSeasonPreview">Saved format: -</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Release Date (dd-mm-yyyy)</label>
                            <input
                                type="date"
                                name="tahun_rilis"
                                id="editTahunInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('tahun_rilis') : ''); ?>"
                                min="1990-01-01"
                                max="2099-12-31"
                                required
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Main Genre</label>
                            <input
                                type="text"
                                name="genre_utama"
                                id="editGenreInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('genre_utama') : ''); ?>"
                                required
                            >
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Adaptation Source</label>
                            <input
                                type="text"
                                name="sumber_adaptasi"
                                id="editSumberInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('sumber_adaptasi') : ''); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Director</label>
                            <input
                                type="text"
                                name="sutradara"
                                id="editSutradaraInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('sutradara') : ''); ?>"
                                required
                            >
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Episode Count</label>
                            <input
                                type="number"
                                name="jumlah_episode"
                                id="editEpisodeInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('jumlah_episode') : ''); ?>"
                                min="1"
                                max="5000"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Replace Poster (Leave blank to keep current)</label>
                        <input
                            type="file"
                            name="nama_file_gambar"
                            id="editPosterInput"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                        >
                        <div id="editPosterPreviewWrap" class="mt-2 <?php echo e(old('_form_mode') === 'edit' && old('_edit_poster') ? '' : 'd-none'); ?>">
                            <img
                                id="editPosterPreview"
                                src="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_poster') : ''); ?>"
                                alt="Poster Preview"
                                class="rounded border"
                                style="height: 110px; object-fit: cover;"
                            >
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-3 fw-semibold">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold text-danger">Delete Project</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deleteProjectForm" action="" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div class="modal-body">
                    <p class="small text-muted mb-1">Are you sure you want to delete this project and its poster file?</p>
                    <p class="fw-bold text-dark mb-0" id="deleteProjectTitle"></p>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tipeFilter = document.getElementById('tipeFilter');
    const musimFilter = document.getElementById('musimFilter');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const tableContainer = document.getElementById('projects-table-container');
    const downloadPdfBtn = document.getElementById('downloadPdfBtn');

    const indexUrl = "<?php echo e(route('admin.projects.index')); ?>";
    const pdfBaseUrl = "<?php echo e(route('admin.projects.pdf')); ?>";
    let debounceTimer = null;

    function updateSeasonPreview(seasonSelectId, dateInputId, previewId) {
        const seasonSelect = document.getElementById(seasonSelectId);
        const dateInput = document.getElementById(dateInputId);
        const previewEl = document.getElementById(previewId);
        if (!seasonSelect || !dateInput || !previewEl) return;

        const season = seasonSelect.value;
        const dateVal = dateInput.value;
        const year = dateVal ? dateVal.split('-')[0] : '';

        if (season && year) {
            previewEl.textContent = 'Saved format: ' + season + ' ' + year;
        } else if (season) {
            previewEl.textContent = 'Saved format: ' + season + ' (select release date)';
        } else {
            previewEl.textContent = 'Saved format: -';
        }
    }

    const addMusimSelect = document.getElementById('addMusimSelect');
    const addTahunInput = document.getElementById('addTahunInput');
    const editMusimInput = document.getElementById('editMusimInput');
    const editTahunInput = document.getElementById('editTahunInput');

    if (addMusimSelect && addTahunInput) {
        addMusimSelect.addEventListener('change', () => updateSeasonPreview('addMusimSelect', 'addTahunInput', 'addSeasonPreview'));
        addTahunInput.addEventListener('change', () => updateSeasonPreview('addMusimSelect', 'addTahunInput', 'addSeasonPreview'));
        updateSeasonPreview('addMusimSelect', 'addTahunInput', 'addSeasonPreview');
    }

    if (editMusimInput && editTahunInput) {
        editMusimInput.addEventListener('change', () => updateSeasonPreview('editMusimInput', 'editTahunInput', 'editSeasonPreview'));
        editTahunInput.addEventListener('change', () => updateSeasonPreview('editMusimInput', 'editTahunInput', 'editSeasonPreview'));
        updateSeasonPreview('editMusimInput', 'editTahunInput', 'editSeasonPreview');
    }

    function buildQueryParams() {
        const params = new URLSearchParams();
        if (searchInput.value.trim() !== '') {
            params.set('search', searchInput.value.trim());
        }
        if (tipeFilter.value !== '') {
            params.set('tipe', tipeFilter.value);
        }
        if (musimFilter.value !== '') {
            params.set('musim', musimFilter.value);
        }
        return params;
    }

    function fetchProjects(customUrl = null) {
        const params = buildQueryParams();
        const queryString = params.toString();
        const targetUrl = customUrl || (queryString ? `${indexUrl}?${queryString}` : indexUrl);

        downloadPdfBtn.href = queryString ? `${pdfBaseUrl}?${queryString}` : pdfBaseUrl;
        window.history.replaceState({}, '', targetUrl);

        tableContainer.style.opacity = '0.5';

        fetch(targetUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newContainer = doc.getElementById('projects-table-container');
            if (newContainer) {
                tableContainer.innerHTML = newContainer.innerHTML;
            }
        })
        .finally(() => {
            tableContainer.style.opacity = '1';
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchProjects(), 300);
    });

    tipeFilter.addEventListener('change', () => fetchProjects());
    musimFilter.addEventListener('change', () => fetchProjects());

    resetFilterBtn.addEventListener('click', function () {
        searchInput.value = '';
        tipeFilter.value = '';
        musimFilter.value = '';
        fetchProjects();
    });

    tableContainer.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchProjects(pageLink.href);
            return;
        }

        const editBtn = e.target.closest('.btn-edit-project');
        if (editBtn) {
            const form = document.getElementById('editProjectForm');
            form.action = editBtn.dataset.url;
            document.getElementById('editUrlInput').value = editBtn.dataset.url;
            document.getElementById('editJudulInput').value = editBtn.dataset.judul || '';
            document.getElementById('editTipeInput').value = editBtn.dataset.tipe || '';
            document.getElementById('editTahunInput').value = editBtn.dataset.tahun || '';
            document.getElementById('editGenreInput').value = editBtn.dataset.genre || '';
            document.getElementById('editSumberInput').value = editBtn.dataset.sumber || '';
            document.getElementById('editSutradaraInput').value = editBtn.dataset.sutradara || '';
            document.getElementById('editEpisodeInput').value = editBtn.dataset.episode || '';

            const rawMusim = editBtn.dataset.musim || '';
            const seasonOnly = rawMusim.split(' ')[0] || '';
            document.getElementById('editMusimInput').value = seasonOnly;
            updateSeasonPreview('editMusimInput', 'editTahunInput', 'editSeasonPreview');

            const posterUrl = editBtn.dataset.poster || '';
            document.getElementById('editCurrentPosterInput').value = posterUrl;
            document.getElementById('editPosterInput').value = '';

            const previewWrap = document.getElementById('editPosterPreviewWrap');
            const previewImg = document.getElementById('editPosterPreview');
            if (posterUrl) {
                previewImg.src = posterUrl;
                previewWrap.classList.remove('d-none');
            } else {
                previewImg.src = '';
                previewWrap.classList.add('d-none');
            }
            return;
        }

        const deleteBtn = e.target.closest('.btn-delete-project');
        if (deleteBtn) {
            document.getElementById('deleteProjectForm').action = deleteBtn.dataset.url;
            document.getElementById('deleteProjectTitle').textContent = deleteBtn.dataset.judul || '';
        }
    });

    function bindImagePreview(inputId, wrapId, imgId) {
        const input = document.getElementById(inputId);
        const wrap = document.getElementById(wrapId);
        const img = document.getElementById(imgId);
        if (!input) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                img.src = URL.createObjectURL(file);
                wrap.classList.remove('d-none');
            }
        });
    }

    bindImagePreview('addPosterInput', 'addPosterPreviewWrap', 'addPosterPreview');
    bindImagePreview('editPosterInput', 'editPosterPreviewWrap', 'editPosterPreview');

    <?php if($errors->any()): ?>
        const formMode = "<?php echo e(old('_form_mode')); ?>";
        if (formMode === 'create' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('addProjectModal')).show();
        } else if (formMode === 'edit' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('editProjectModal')).show();
        }
    <?php endif; ?>
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/page/projects.blade.php ENDPATH**/ ?>