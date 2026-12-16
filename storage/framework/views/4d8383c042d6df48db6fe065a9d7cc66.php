

<?php $__env->startSection('title', 'Laporan Rekapitulasi — HANJANI'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid-4">
    <div class="card">
        <div>Total Batch Tanaman</div>
        <div class="stat-value"><?php echo e($totalBatches); ?></div>
    </div>
    <div class="card">
        <div>Total Log Sensor</div>
        <div class="stat-value"><?php echo e($totalSensors); ?></div>
    </div>
    <div class="card">
        <div>Total Stok AB Mix</div>
        <div class="stat-value"><?php echo e(number_format((float) $totalStockMl, 0)); ?> ml</div>
    </div>
    <div class="card">
        <div>Total Hasil Panen</div>
        <div class="stat-value"><?php echo e(number_format((float) $totalHarvestKg, 2)); ?> kg</div>
    </div>
</div>

<div class="card">
    <h2>Laporan Rekapitulasi Per Instalasi Hidroponik</h2>
    <table>
        <thead>
            <tr>
                <th>Instalasi</th>
                <th>Tipe Sistem</th>
                <th>Batch Aktif</th>
                <th>Log Sensor</th>
                <th>Dosis AB Mix Rekomendasi</th>
                <th>Estimasi Panen / Hari</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($row['installation']->code); ?></strong> — <?php echo e($row['installation']->name); ?></td>
                    <td><span class="badge"><?php echo e($row['system_type']); ?></span></td>
                    <td><?php echo e($row['batch_count']); ?></td>
                    <td><?php echo e($row['sensor_count']); ?></td>
                    <td><?php echo e($row['recommended_ml']); ?> ml</td>
                    <td><strong><?php echo e($row['estimated_daily_yield_kg']); ?> kg</strong></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/reports/index.blade.php ENDPATH**/ ?>