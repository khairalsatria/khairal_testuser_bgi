<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Sistem Informasi'); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; }

        /* NAVBAR */
        .navbar { background: #2c6fad; padding: 0 30px; display: flex; align-items: center; gap: 0; }
        .navbar-brand { color: #fff; font-size: 17px; font-weight: bold; padding: 14px 20px 14px 0; text-decoration: none; white-space: nowrap; }
        .navbar-menu { display: flex; gap: 0; margin-left: 10px; }
        .navbar-menu a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            padding: 14px 18px;
            font-size: 14px;
            border-bottom: 3px solid transparent;
            transition: all .2s;
        }
        .navbar-menu a:hover { color: #fff; background: rgba(255,255,255,.1); }
        .navbar-menu a.active { color: #fff; border-bottom: 3px solid #fff; font-weight: bold; }

        /* CONTAINER */
        .container { max-width: 1050px; margin: 30px auto; background: #fff; padding: 28px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-bottom: 20px; color: #2c6fad; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; }

        /* TABLE */
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px 14px; text-align: left; }
        th { background: #2c6fad; color: #fff; }
        tr:nth-child(even) { background: #f7f9fc; }
        tr:hover { background: #eef4ff; }

        /* BUTTONS */
        .btn { display: inline-block; padding: 6px 14px; border-radius: 4px; text-decoration: none; color: #fff; font-size: 13px; cursor: pointer; border: none; }
        .btn-success   { background: #28a745; }
        .btn-warning   { background: #fd7e14; }
        .btn-danger    { background: #dc3545; }
        .btn-secondary { background: #6c757d; }
        .mb-3 { margin-bottom: 16px; }

        /* ALERTS */
        .alert-success { background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 4px; margin-bottom: 18px; border: 1px solid #c3e6cb; }

        /* FORM */
        label { display: block; margin-top: 14px; font-weight: bold; margin-bottom: 4px; }
        input[type=text], select { width: 100%; max-width: 380px; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        input[type=text]:focus, select:focus { outline: none; border-color: #2c6fad; box-shadow: 0 0 0 2px rgba(44,111,173,.15); }
        .error-msg { color: #dc3545; font-size: 13px; margin-top: 3px; }
        .form-actions { margin-top: 22px; }
        .pk-box { padding: 8px 10px; background: #f0f2f5; border: 1px solid #ccc; border-radius: 4px; display: inline-block; min-width: 200px; font-size: 14px; color: #555; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="navbar-brand">🎓 Sistem Informasi</a>
        <div class="navbar-menu">
            <a href="<?php echo e(route('mahasiswa.index')); ?>" class="<?php echo e(request()->is('mahasiswa*') ? 'active' : ''); ?>">Mahasiswa</a>
            <a href="<?php echo e(route('dosen.index')); ?>"     class="<?php echo e(request()->is('dosen*')     ? 'active' : ''); ?>">Dosen</a>
            <a href="<?php echo e(route('prodi.index')); ?>"     class="<?php echo e(request()->is('prodi*')     ? 'active' : ''); ?>">Prodi</a>
        </div>
    </div>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert-success">✅ <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/layouts/app.blade.php ENDPATH**/ ?>