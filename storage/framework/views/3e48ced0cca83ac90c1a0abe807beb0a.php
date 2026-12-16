

<?php $__env->startSection('title', 'Jadwal Semai & Panen — HANJANI'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Cari &amp; Filter Batch Tanaman</h2>
    <form method="GET" action="<?php echo e(route('batches.index')); ?>" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode batch / tanaman..." value="<?php echo e($filters['q']); ?>">
        <select name="installation_id">
            <option value="">Semua Instalasi</option>
            <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($inst->id); ?>" <?php echo e((string) $filters['installation_id'] === (string) $inst->id ? 'selected' : ''); ?>>
                    <?php echo e($inst->code); ?> — <?php echo e($inst->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="<?php echo e(route('batches.index')); ?>" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Tambah Jadwal Semai &amp; Panen</h3>
        <form action="<?php echo e(route('batches.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Instalasi</label>
            <select name="greenhouse_installation_id" required>
                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inst->id); ?>"><?php echo e($inst->code); ?> — <?php echo e($inst->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <label>Kode Batch</label>
            <input type="text" name="batch_code" placeholder="BATCH-NFT-102" required>

            <label>Jenis Tanaman</label>
            <input type="text" name="crop_name" placeholder="Selada Kriting" required>

            <label>Jumlah Tanaman</label>
            <input type="number" name="plant_count" value="100" min="1" required>

            <label>Tanggal Semai</label>
            <input type="date" name="seeding_date" value="<?php echo e(date('Y-m-d')); ?>" required>

            <label>Estimasi Tanggal Panen</label>
            <input type="date" name="expected_harvest_date" value="<?php echo e(date('Y-m-d', strtotime('+30 days'))); ?>" required>

            <label>Fase Pertumbuhan</label>
            <input type="text" name="growth_stage" value="Semai" required>

            <button type="submit" class="btn">Simpan Batch</button>
        </form>
    </div>

    <div class="card">
        <h3>Catat Hasil Panen</h3>
        <form action="<?php echo e(route('harvests.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Batch Tanaman</label>
            <select name="crop_batch_id" required>
                <?php $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>"><?php echo e($b->batch_code); ?> — <?php echo e($b->crop_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <label>Tanggal Panen</label>
            <input type="date" name="harvest_date" value="<?php echo e(date('Y-m-d')); ?>" required>

            <label>Berat Panen (kg)</label>
            <input type="number" step="0.01" name="weight_kg" placeholder="12.50" required>

            <label>Grade Kualitas</label>
            <input type="text" name="quality_grade" value="Grade A" required>

            <label>Catatan</label>
            <input type="text" name="notes" placeholder="Kondisi daun segar">

            <button type="submit" class="btn">Simpan Panen</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>Daftar Batch Semai &amp; Estimasi Panen</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Batch</th>
                <th>Tanaman &amp; Instalasi</th>
                <th>Semai</th>
                <th>Estimasi Panen</th>
                <th>Fase</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($batch->batch_code); ?></strong></td>
                    <td><?php echo e($batch->crop_name); ?> (<?php echo e($batch->plant_count); ?>) — <?php echo e($batch->installation->code ?? '-'); ?></td>
                    <td><?php echo e($batch->seeding_date->format('Y-m-d')); ?></td>
                    <td><?php echo e($batch->expected_harvest_date->format('Y-m-d')); ?></td>
                    <td><?php echo e($batch->growth_stage); ?></td>
                    <td>
                        <form action="<?php echo e(route('batches.destroy', $batch)); ?>" method="POST" class="inline-form">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6">Belum ada data batch.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Riwayat Hasil Panen</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Batch</th>
                <th>Berat (kg)</th>
                <th>Grade</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $harvests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($h->harvest_date->format('Y-m-d')); ?></td>
                    <td><?php echo e($h->cropBatch->batch_code ?? '-'); ?> (<?php echo e($h->cropBatch->crop_name ?? '-'); ?>)</td>
                    <td><strong><?php echo e($h->weight_kg); ?> kg</strong></td>
                    <td><?php echo e($h->quality_grade); ?></td>
                    <td><?php echo e($h->notes ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5">Belum ada catatan panen.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/crop_batches/index.blade.php ENDPATH**/ ?>