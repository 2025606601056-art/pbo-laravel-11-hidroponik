

<?php $__env->startSection('title', 'Login — HANJANI Hydroponics'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width: 440px; margin: 40px auto;">
    <h2>Masuk ke Sistem Hidroponik</h2>
    <p style="font-size:0.9rem; color:#475569; margin-bottom:16px;">
        Gunakan akun bawaan: <strong>admin@hanjanihydro.id</strong> (Admin) atau <strong>operator@hanjanihydro.id</strong> (User) — password: <strong>password123</strong>
    </p>

    <form action="<?php echo e(route('login.post')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?php echo e(old('email', 'admin@hanjanihydro.id')); ?>" required>

        <label for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" value="password123" required>

        <button type="submit" class="btn" style="width:100%;">Login</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/auth/login.blade.php ENDPATH**/ ?>