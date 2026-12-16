

<?php $__env->startSection('title', 'Nutrisi AB Mix — HANJANI'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Pencarian Stok Nutrisi AB Mix</h2>
    <form method="GET" action="<?php echo e(route('nutrients.index')); ?>" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode / nama formula..." value="<?php echo e($q); ?>">
        <button type="submit" class="btn">Cari</button>
        <a href="<?php echo e(route('nutrients.index')); ?>" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="card">
    <h3>Tambah Stok Nutrisi AB Mix</h3>
    <form action="<?php echo e(route('nutrients.store')); ?>" method="POST" class="grid-4">
        <?php echo csrf_field(); ?>
        <div>
            <label>Kode</label>
            <input type="text" name="code" placeholder="NUT-AB-03" required>
        </div>
        <div>
            <label>Nama Nutrisi</label>
            <input type="text" name="name" placeholder="AB Mix Selada" required>
        </div>
        <div>
            <label>Stok (ml)</label>
            <input type="number" step="0.01" name="stock_ml" value="3000" required>
        </div>
        <div>
            <label>Target PPM</label>
            <input type="number" name="target_ppm" value="850" required>
        </div>
        <div>
            <label>Instalasi Terkait</label>
            <select name="greenhouse_installation_id">
                <option value="">Umum</option>
                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inst->id); ?>"><?php echo e($inst->code); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label>Formula</label>
            <input type="text" name="formula_type" value="AB Mix" required>
        </div>
        <div style="grid-column: span 2; display:flex; align-items:flex-end;">
            <button type="submit" class="btn">Simpan Stok Nutrisi</button>
        </div>
    </form>
</div>

<div class="card">
    <h3>Daftar Inventaris &amp; Penerapan Dosis Nutrisi</h3>
    <table>
        <thead>
            <tr>
                <th>Kode &amp; Nama</th>
                <th>Target PPM</th>
                <th>Sisa Stok</th>
                <th>Terapkan Dosis ke Instalasi</th>
                <th>Hapus</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $nutrients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nut): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($nut->code); ?></strong> — <?php echo e($nut->name); ?></td>
                    <td><?php echo e($nut->target_ppm); ?> PPM</td>
                    <td><strong><?php echo e($nut->stock_ml); ?> ml</strong></td>
                    <td>
                        <form action="<?php echo e(route('nutrients.dose', $nut)); ?>" method="POST" class="inline-form">
                            <?php echo csrf_field(); ?>
                            <select name="installation_id" required>
                                <?php $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($inst->id); ?>"><?php echo e($inst->code); ?> (<?php echo e($inst->system_type); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <input type="number" step="10" name="target_ppm" value="<?php echo e($nut->target_ppm); ?>" style="width:90px;" required>
                            <input type="number" step="0.1" name="custom_ml" placeholder="Auto ml" style="width:95px;">
                            <button type="submit" class="btn">Dosis</button>
                        </form>
                    </td>
                    <td>
                        <form action="<?php echo e(route('nutrients.destroy', $nut)); ?>" method="POST" class="inline-form">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5">Belum ada stok nutrisi.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/nutrients/index.blade.php ENDPATH**/ ?>