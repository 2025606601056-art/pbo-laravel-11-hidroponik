<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'HANJANI — Hidroponik & Greenhouse'); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f7f5;
            color: #132a22;
            line-height: 1.5;
        }
        nav {
            background: #0f3d2e;
            color: #ecfdf5;
            padding: 14px 4%;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .nav-brand {
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #86efac;
            text-decoration: none;
            font-size: 1.05rem;
        }
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .nav-links a, .nav-links button {
            color: #ecfdf5;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 7px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.06);
            cursor: pointer;
        }
        .nav-links a:hover, .nav-links button:hover {
            background: rgba(74, 222, 128, 0.22);
        }
        .container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 4%;
        }
        .alert-success {
            background: #dcfce7;
            color: #14532d;
            border: 1px solid #86efac;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #fee2e2;
            color: #7f1d1d;
            border: 1px solid #fca5a5;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #d1e3db;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 4px 14px rgba(15, 61, 46, 0.05);
            margin-bottom: 18px;
        }
        .card h2, .card h3 {
            margin-bottom: 12px;
            color: #0f3d2e;
        }
        .stat-value {
            font-size: 1.65rem;
            font-weight: 800;
            color: #15803d;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #e2ece7;
        }
        th { background: #f0fdf4; color: #0f3d2e; }
        input, select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-top: 4px;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            background: #16a34a;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.88rem;
        }
        .btn:hover { background: #15803d; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-secondary { background: #334155; }
        .inline-form { display: inline-flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .inline-form input, .inline-form select { width: auto; margin: 0; }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
        }
        .badge-warn {
            background: #fef3c7;
            color: #92400e;
        }
    </style>
</head>
<body>
    <nav>
        <a href="<?php echo e(route('landing')); ?>" class="nav-brand">H-YDROPONICS / ANJANI</a>
        <?php if(auth()->guard()->check()): ?>
            <div class="nav-links">
                <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                <a href="<?php echo e(route('installations.index')); ?>">Instalasi</a>
                <a href="<?php echo e(route('batches.index')); ?>">Semai &amp; Panen</a>
                <a href="<?php echo e(route('nutrients.index')); ?>">Nutrisi AB Mix</a>
                <a href="<?php echo e(route('sensors.index')); ?>">Sensor pH/PPM</a>
                <a href="<?php echo e(route('reports.index')); ?>">Laporan</a>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit">Logout (<?php echo e(auth()->user()->role); ?>)</button>
                </form>
            </div>
        <?php endif; ?>
    </nav>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert-error">
                <ul style="padding-left: 18px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/layouts/app.blade.php ENDPATH**/ ?>