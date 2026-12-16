

<?php $__env->startSection('title', 'Dashboard — HANJANI Hydroponics'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid-4">
    <div class="card">
        <div>Total Instalasi</div>
        <div class="stat-value"><?php echo e($stats['total_installations']); ?></div>
    </div>
    <div class="card">
        <div>Populasi Tanaman Aktif</div>
        <div class="stat-value"><?php echo e(number_format($stats['total_plants'])); ?></div>
    </div>
    <div class="card">
        <div>Total Stok AB Mix</div>
        <div class="stat-value"><?php echo e(number_format((float) $stats['total_nutrient_ml'], 0)); ?> ml</div>
    </div>
    <div class="card">
        <div>Total Panen Tercatat</div>
        <div class="stat-value"><?php echo e(number_format((float) $stats['total_harvest_kg'], 2)); ?> kg</div>
    </div>
</div>

<div class="card">
    <h2>Kalkulator Dosis Nutrisi AB Mix &amp; Estimasi Produksi (Domain PBO)</h2>
    <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="grid-4" style="align-items: end;">
        <div>
            <label>Pilih Instalasi</label>
            <select name="sim_installation_id">
                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inst->id); ?>" <?php echo e(request('sim_installation_id') == $inst->id ? 'selected' : ''); ?>>
                        <?php echo e($inst->code); ?> — <?php echo e($inst->name); ?> (<?php echo e($inst->system_type); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label>Pilih Nutrisi AB Mix</label>
            <select name="sim_nutrient_id">
                <?php $__currentLoopData = $nutrients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nut): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($nut->id); ?>" <?php echo e(request('sim_nutrient_id') == $nut->id ? 'selected' : ''); ?>>
                        <?php echo e($nut->code); ?> — <?php echo e($nut->name); ?> (<?php echo e($nut->stock_ml); ?> ml)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label>Target PPM</label>
            <input type="number" step="10" name="target_ppm" value="<?php echo e(request('target_ppm', 850)); ?>">
        </div>
        <div>
            <button type="submit" class="btn">Hitung Simulasi</button>
        </div>
    </form>

    <?php if($simulationResult): ?>
        <?php if($simulationResult['ok']): ?>
            <div class="alert-success" style="margin-top: 10px;">
                <strong><?php echo e($simulationResult['data']['system']); ?></strong> (<?php echo e($simulationResult['data']['type']); ?>) —
                Rekomendasi AB Mix: <strong><?php echo e($simulationResult['data']['recommended_ml']); ?> ml</strong> |
                Estimasi Panen Harian: <strong><?php echo e($simulationResult['data']['estimated_daily_yield_kg']); ?> kg/hari</strong> |
                Sisa Stok Setelah Dosis: <strong><?php echo e($simulationResult['data']['remaining_stock_ml']); ?> ml</strong>
            </div>
        <?php else: ?>
            <div class="alert-error" style="margin-top: 10px;"><?php echo e($simulationResult['message']); ?></div>
        <?php endif; ?>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Sistem</th>
                <th>Tipe</th>
                <th>Rekomendasi AB Mix</th>
                <th>Estimasi Hasil / Hari</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $domainCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($card['summary']); ?></td>
                    <td><span class="badge"><?php echo e($card['type']); ?></span></td>
                    <td><?php echo e($card['recommended_ml']); ?> ml</td>
                    <td><?php echo e($card['estimated_yield_kg']); ?> kg</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Log Sensor pH &amp; PPM Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Instalasi</th>
                    <th>pH</th>
                    <th>PPM</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentSensors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($log->installation->code ?? '-'); ?></td>
                        <td><?php echo e($log->ph_value); ?></td>
                        <td><?php echo e($log->ppm_value); ?></td>
                        <td>
                            <span class="badge <?php echo e($log->status !== 'Optimal' ? 'badge-warn' : ''); ?>"><?php echo e($log->status); ?></span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4">Belum ada log sensor.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Jadwal Semai &amp; Panen Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Tanaman</th>
                    <th>Semai</th>
                    <th>Estimasi Panen</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($batch->batch_code); ?></td>
                        <td><?php echo e($batch->crop_name); ?> (<?php echo e($batch->plant_count); ?>)</td>
                        <td><?php echo e($batch->seeding_date->format('Y-m-d')); ?></td>
                        <td><?php echo e($batch->expected_harvest_date->format('Y-m-d')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4">Belum ada batch tanaman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/dashboard/index.blade.php ENDPATH**/ ?>