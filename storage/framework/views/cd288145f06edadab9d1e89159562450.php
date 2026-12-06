<?php $__env->startSection('title', 'Manage Events & News'); ?>
<?php $__env->startSection('page-title', 'Events & News Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Events & News Data</h4>
        <p class="text-muted small mb-0">Manage company announcements, news updates, and event reports.</p>
    </div>
    <div>
        <button
            type="button"
            class="btn btn-a1 btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#addEventModal"
        >
            <i class="bi bi-plus-lg"></i>
            <span>Add Event / News</span>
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
            <div class="col-md-7">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        id="searchInput"
                        class="form-control"
                        value="<?php echo e(request('search')); ?>"
                        placeholder="Search event or news title..."
                    >
                </div>
            </div>
            <div class="col-md-4">
                <select id="typeFilter" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="event" <?php echo e(request('type') === 'event' ? 'selected' : ''); ?>>Event</option>
                    <option value="news" <?php echo e(request('type') === 'news' ? 'selected' : ''); ?>>News</option>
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

<div id="events-table-container">
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 55px;">No</th>
                        <th>Title</th>
                        <th style="width: 110px;">Type</th>
                        <th style="width: 140px;">Date</th>
                        <th style="width: 150px;">Created At</th>
                        <th style="width: 110px;">Link</th>
                        <th class="text-end pe-4" style="width: 175px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <?php echo e(method_exists($events, 'firstItem') ? $events->firstItem() + $index : $loop->iteration); ?>

                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo e($event->nama); ?></div>
                            </td>
                            <td>
                                <?php if($event->type === 'event'): ?>
                                    <span class="badge text-bg-primary text-uppercase">Event</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success text-uppercase">News</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted">
                                <?php echo e($event->tanggal_event ? $event->tanggal_event->format('d-m-Y') : '-'); ?>

                            </td>
                            <td class="text-muted small">
                                <?php echo e($event->created_at ? $event->created_at->format('d-m-Y H:i') : '-'); ?>

                            </td>
                            <td>
                                <a href="<?php echo e($event->link); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm py-0 px-2 small">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Open
                                </a>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1 btn-edit-event"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editEventModal"
                                        data-url="<?php echo e(route('admin.events.update', $event->id)); ?>"
                                        data-nama="<?php echo e($event->nama); ?>"
                                        data-type="<?php echo e($event->type); ?>"
                                        data-tanggal="<?php echo e($event->tanggal_event ? $event->tanggal_event->format('Y-m-d') : ''); ?>"
                                        data-link="<?php echo e($event->link); ?>"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1 btn-delete-event"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteEventModal"
                                        data-url="<?php echo e(route('admin.events.destroy', $event->id)); ?>"
                                        data-nama="<?php echo e($event->nama); ?>"
                                    >
                                        <i class="bi bi-trash"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No event or news data found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($events, 'hasPages') && $events->hasPages()): ?>
            <div class="card-footer bg-white py-3 px-4">
                <?php echo e($events->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Add New Event / News</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.events.store')); ?>" method="POST">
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
                        <label class="form-label small fw-semibold">Title</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'create' ? old('nama') : ''); ?>"
                            placeholder="Example: ANIME EXPO 2026 Event Report"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Category Type</label>
                            <select name="type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="event" <?php echo e(old('_form_mode') === 'create' && old('type') === 'event' ? 'selected' : ''); ?>>Event</option>
                                <option value="news" <?php echo e(old('_form_mode') === 'create' && old('type') === 'news' ? 'selected' : ''); ?>>News</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Event / News Date</label>
                            <input
                                type="date"
                                name="tanggal_event"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'create' ? old('tanggal_event') : date('Y-m-d')); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">External Link URL</label>
                        <input
                            type="url"
                            name="link"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'create' ? old('link') : ''); ?>"
                            placeholder="https://example.com/news/article-slug"
                            required
                        >
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-a1 btn-sm px-3">Save Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Edit Event / News</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editEventForm" action="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_url') : ''); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_url" id="editUrlInput" value="<?php echo e(old('_form_mode') === 'edit' ? old('_edit_url') : ''); ?>">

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
                        <label class="form-label small fw-semibold">Title</label>
                        <input
                            type="text"
                            name="nama"
                            id="editNamaInput"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'edit' ? old('nama') : ''); ?>"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Category Type</label>
                            <select name="type" id="editTypeInput" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="event" <?php echo e(old('_form_mode') === 'edit' && old('type') === 'event' ? 'selected' : ''); ?>>Event</option>
                                <option value="news" <?php echo e(old('_form_mode') === 'edit' && old('type') === 'news' ? 'selected' : ''); ?>>News</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Event / News Date</label>
                            <input
                                type="date"
                                name="tanggal_event"
                                id="editTanggalInput"
                                class="form-control"
                                value="<?php echo e(old('_form_mode') === 'edit' ? old('tanggal_event') : ''); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">External Link URL</label>
                        <input
                            type="url"
                            name="link"
                            id="editLinkInput"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'edit' ? old('link') : ''); ?>"
                            required
                        >
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-3 fw-semibold">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold text-danger">Delete Event / News</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deleteEventForm" action="" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div class="modal-body">
                    <p class="small text-muted mb-1">Are you sure you want to delete this item?</p>
                    <p class="fw-bold text-dark mb-0" id="deleteEventTitle"></p>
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
    const typeFilter = document.getElementById('typeFilter');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const tableContainer = document.getElementById('events-table-container');

    const indexUrl = "<?php echo e(route('admin.events.index')); ?>";
    let debounceTimer = null;

    function buildQueryParams() {
        const params = new URLSearchParams();
        if (searchInput.value.trim() !== '') {
            params.set('search', searchInput.value.trim());
        }
        if (typeFilter.value !== '') {
            params.set('type', typeFilter.value);
        }
        return params;
    }

    function fetchEvents(customUrl = null) {
        const params = buildQueryParams();
        const queryString = params.toString();
        const targetUrl = customUrl || (queryString ? `${indexUrl}?${queryString}` : indexUrl);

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
            const newContainer = doc.getElementById('events-table-container');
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
        debounceTimer = setTimeout(() => fetchEvents(), 300);
    });

    typeFilter.addEventListener('change', () => fetchEvents());

    resetFilterBtn.addEventListener('click', function () {
        searchInput.value = '';
        typeFilter.value = '';
        fetchEvents();
    });

    tableContainer.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchEvents(pageLink.href);
            return;
        }

        const editBtn = e.target.closest('.btn-edit-event');
        if (editBtn) {
            const form = document.getElementById('editEventForm');
            form.action = editBtn.dataset.url;
            document.getElementById('editUrlInput').value = editBtn.dataset.url;
            document.getElementById('editNamaInput').value = editBtn.dataset.nama || '';
            document.getElementById('editTypeInput').value = editBtn.dataset.type || '';
            document.getElementById('editTanggalInput').value = editBtn.dataset.tanggal || '';
            document.getElementById('editLinkInput').value = editBtn.dataset.link || '';
            return;
        }

        const deleteBtn = e.target.closest('.btn-delete-event');
        if (deleteBtn) {
            document.getElementById('deleteEventForm').action = deleteBtn.dataset.url;
            document.getElementById('deleteEventTitle').textContent = deleteBtn.dataset.nama || '';
        }
    });

    <?php if($errors->any()): ?>
        const formMode = "<?php echo e(old('_form_mode')); ?>";
        if (formMode === 'create' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('addEventModal')).show();
        } else if (formMode === 'edit' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('editEventModal')).show();
        }
    <?php endif; ?>
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/page/event.blade.php ENDPATH**/ ?>