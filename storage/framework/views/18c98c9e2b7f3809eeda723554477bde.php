<?php $__env->startSection('title', 'Manage Users'); ?>
<?php $__env->startSection('page-title', 'Users Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Users Data</h4>
        <p class="text-muted small mb-0">List of administrator accounts with access to the admin panel.</p>
    </div>
    <div>
        <button
            type="button"
            class="btn btn-a1 btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#addUserModal"
        >
            <i class="bi bi-person-plus"></i>
            <span>Add User</span>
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

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 small" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?php echo e(session('error')); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-11">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        id="searchUserInput"
                        class="form-control"
                        value="<?php echo e(request('search')); ?>"
                        placeholder="Search user name or email..."
                    >
                </div>
            </div>
            <div class="col-md-1 text-end">
                <button type="button" id="resetUserFilterBtn" class="btn btn-outline-secondary btn-sm w-100" title="Reset Search">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="users-table-container">
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 60px;">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th style="width: 170px;">Registered At</th>
                        <th class="text-end pe-4" style="width: 185px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $isCurrentAdmin = (int) session('admin_id') === (int) $user->id;
                            $initial = strtoupper(mb_substr($user->name, 0, 1));
                        ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <?php echo e(method_exists($users, 'firstItem') ? $users->firstItem() + $index : $loop->iteration); ?>

                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div
                                        class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center"
                                        style="width: 34px; height: 34px; font-size: 0.85rem;"
                                    >
                                        <?php echo e($initial); ?>

                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark"><?php echo e($user->name); ?></span>
                                        <?php if($isCurrentAdmin): ?>
                                            <span class="badge text-bg-success ms-1" style="font-size: 0.7rem;">Active</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted"><?php echo e($user->email); ?></td>
                            <td class="text-muted small">
                                <?php echo e($user->created_at ? $user->created_at->format('d M Y') : '-'); ?>

                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1 btn-edit-user"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal"
                                        data-url="<?php echo e(route('admin.users.update', $user->id)); ?>"
                                        data-name="<?php echo e($user->name); ?>"
                                        data-email="<?php echo e($user->email); ?>"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <?php if($isCurrentAdmin): ?>
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"
                                            disabled
                                            title="Active account cannot be deleted"
                                        >
                                            <i class="bi bi-trash"></i>
                                            <span>Delete</span>
                                        </button>
                                    <?php else: ?>
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1 btn-delete-user"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal"
                                            data-url="<?php echo e(route('admin.users.destroy', $user->id)); ?>"
                                            data-name="<?php echo e($user->name); ?>"
                                        >
                                            <i class="bi bi-trash"></i>
                                            <span>Delete</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                No user data found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($users, 'hasPages') && $users->hasPages()): ?>
            <div class="card-footer bg-white py-3 px-4">
                <?php echo e($users->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Add New User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.users.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_form_mode" value="create_user">
                <div class="modal-body">
                    <?php if($errors->any() && old('_form_mode') === 'create_user'): ?>
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'create_user' ? old('name') : ''); ?>"
                            placeholder="Example: Staff Admin"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'create_user' ? old('email') : ''); ?>"
                            placeholder="Example: staff@aipictures.com"
                            required
                        >
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password (Minimum 6 characters)</label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="addUserPassword"
                                class="form-control"
                                placeholder="Enter password..."
                                minlength="6"
                                required
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary toggle-password-btn"
                                data-target="addUserPassword"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-a1 btn-sm px-3">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">Edit User Data</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" action="<?php echo e(old('_form_mode') === 'edit_user' ? old('_edit_url') : ''); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="_form_mode" value="edit_user">
                <input type="hidden" name="_edit_url" id="editUserUrlInput" value="<?php echo e(old('_form_mode') === 'edit_user' ? old('_edit_url') : ''); ?>">

                <div class="modal-body">
                    <?php if($errors->any() && old('_form_mode') === 'edit_user'): ?>
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            id="editUserNameInput"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'edit_user' ? old('name') : ''); ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="editUserEmailInput"
                            class="form-control"
                            value="<?php echo e(old('_form_mode') === 'edit_user' ? old('email') : ''); ?>"
                            required
                        >
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">New Password (Leave blank to keep current)</label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="editUserPassword"
                                class="form-control"
                                placeholder="Fill in if you want to change password..."
                                minlength="6"
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary toggle-password-btn"
                                data-target="editUserPassword"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-3 fw-semibold">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold text-danger">Delete User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deleteUserForm" action="" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div class="modal-body">
                    <p class="small text-muted mb-1">Are you sure you want to delete this user account?</p>
                    <p class="fw-bold text-dark mb-0" id="deleteUserName"></p>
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
    const searchInput = document.getElementById('searchUserInput');
    const resetFilterBtn = document.getElementById('resetUserFilterBtn');
    const tableContainer = document.getElementById('users-table-container');
    const indexUrl = "<?php echo e(route('admin.users.index')); ?>";
    let debounceTimer = null;

    function fetchUsers(customUrl = null) {
        const params = new URLSearchParams();
        if (searchInput.value.trim() !== '') {
            params.set('search', searchInput.value.trim());
        }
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
            const newContainer = doc.getElementById('users-table-container');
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
        debounceTimer = setTimeout(() => fetchUsers(), 300);
    });

    resetFilterBtn.addEventListener('click', function () {
        searchInput.value = '';
        fetchUsers();
    });

    tableContainer.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchUsers(pageLink.href);
            return;
        }

        const editBtn = e.target.closest('.btn-edit-user');
        if (editBtn) {
            const form = document.getElementById('editUserForm');
            form.action = editBtn.dataset.url;
            document.getElementById('editUserUrlInput').value = editBtn.dataset.url;
            document.getElementById('editUserNameInput').value = editBtn.dataset.name || '';
            document.getElementById('editUserEmailInput').value = editBtn.dataset.email || '';
            document.getElementById('editUserPassword').value = '';
            return;
        }

        const deleteBtn = e.target.closest('.btn-delete-user');
        if (deleteBtn) {
            document.getElementById('deleteUserForm').action = deleteBtn.dataset.url;
            document.getElementById('deleteUserName').textContent = deleteBtn.dataset.name || '';
        }
    });

    document.querySelectorAll('.toggle-password-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (!target) return;

            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });

    <?php if($errors->any()): ?>
        const formMode = "<?php echo e(old('_form_mode')); ?>";
        if (formMode === 'create_user' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('addUserModal')).show();
        } else if (formMode === 'edit_user' && window.bootstrap) {
            new window.bootstrap.Modal(document.getElementById('editUserModal')).show();
        }
    <?php endif; ?>
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/page/user.blade.php ENDPATH**/ ?>