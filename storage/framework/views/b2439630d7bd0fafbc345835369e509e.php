

<?php $__env->startSection('title', 'Sensor pH & PPM — HANJANI'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid-2">
    <div class="card">
        <h2>Catat Pembacaan Sensor pH &amp; PPM</h2>
        <form action="<?php echo e(route('sensors.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Instalasi</label>
            <select name="greenhouse_installation_id" required>
                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inst->id); ?>"><?php echo e($inst->code); ?> — <?php echo e($inst->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <label>Nilai pH (Aman: 5.50 – 6.80)</label>
            <input type="number" step="0.01" name="ph_value" value="6.20" required>

            <label>Nilai PPM (Aman: 400 – 1400)</label>
            <input type="number" name="ppm_value" value="850" required>

            <label>Catatan</label>
            <input type="text" name="notes" placeholder="Pembacaan pagi hari">

            <button type="submit" class="btn">Simpan Pembacaan Sensor</button>
        </form>
    </div>

    <div class="card">
        <h2>Filter Riwayat Sensor</h2>
        <form method="GET" action="<?php echo e(route('sensors.index')); ?>" class="inline-form">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="Optimal" <?php echo e($filters['status'] === 'Optimal' ? 'selected' : ''); ?>>Optimal</option>
                <option value="Perlu Koreksi" <?php echo e($filters['status'] === 'Perlu Koreksi' ? 'selected' : ''); ?>>Perlu Koreksi</option>
            </select>
            <select name="installation_id">
                <option value="">Semua Instalasi</option>
                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inst->id); ?>" <?php echo e((string) $filters['installation_id'] === (string) $inst->id ? 'selected' : ''); ?>>
                        <?php echo e($inst->code); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="<?php echo e(route('sensors.index')); ?>" class="btn btn-secondary">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <h3>Riwayat Pembacaan Sensor pH &amp; PPM</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Instalasi</th>
                <th>pH</th>
                <th>PPM</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(optional($log->recorded_at)->format('Y-m-d H:i') ?? $log->created_at); ?></td>
                    <td><?php echo e($log->installation->code ?? '-'); ?></td>
                    <td><strong><?php echo e($log->ph_value); ?></strong></td>
                    <td><strong><?php echo e($log->ppm_value); ?></strong></td>
                    <td>
                        <span class="badge <?php echo e($log->status !== 'Optimal' ? 'badge-warn' : ''); ?>"><?php echo e($log->status); ?></span>
                    </td>
                    <td><?php echo e($log->notes ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6">Belum ada data sensor.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/sensors/index.blade.php ENDPATH**/ ?>