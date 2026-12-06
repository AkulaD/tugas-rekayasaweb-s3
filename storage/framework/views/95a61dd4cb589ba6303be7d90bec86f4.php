<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - A-1 Pictures</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            padding: 2.5rem;
        }
        .brand-accent {
            border-left: 4px solid #1e4fa3;
            padding-left: 14px;
            margin-bottom: 1.75rem;
        }
        .brand-title {
            color: #1e4fa3;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .btn-a1 {
            background-color: #1e4fa3;
            border-color: #1e4fa3;
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem;
        }
        .btn-a1:hover {
            background-color: #163d82;
            border-color: #163d82;
            color: #ffffff;
        }
        .form-control:focus {
            border-color: #1e4fa3;
            box-shadow: 0 0 0 0.2rem rgba(30, 79, 163, 0.15);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-accent">
            <h4 class="brand-title">A-1 PICTURES</h4>
            <p class="text-muted small mb-0">Administrator Control Panel</p>
        </div>

        <?php if(session('status')): ?>
            <div class="alert alert-success py-2 small">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger py-2 small">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.process')); ?>" method="POST" novalidate>
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">Email Administrator</label>
                <input
                    type="email"
                    class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    id="email"
                    name="email"
                    value="<?php echo e(old('email')); ?>"
                    placeholder="admin@a1pictures.com"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                <input
                    type="password"
                    class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-a1 w-100 mb-3">MASUK KE DASHBOARD</button>

            <div class="text-center">
                <a href="<?php echo e(url('/')); ?>" class="text-decoration-none small text-muted">Kembali ke Halaman Utama</a>
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/auth/login.blade.php ENDPATH**/ ?>