

<?php $__env->startSection('title', 'Instalasi Hidroponik — HANJANI'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Pencarian &amp; Filter Instalasi Hidroponik</h2>
    <form method="GET" action="<?php echo e(route('installations.index')); ?>" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode / nama / zona..." value="<?php echo e($filters['q']); ?>">
        <select name="system_type">
            <option value="">Semua Sistem</option>
            <option value="NFT" <?php echo e($filters['system_type'] === 'NFT' ? 'selected' : ''); ?>>NFT</option>
            <option value="Dutch Bucket" <?php echo e($filters['system_type'] === 'Dutch Bucket' ? 'selected' : ''); ?>>Dutch Bucket</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="<?php echo e(route('installations.index')); ?>" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Tambah Instalasi Baru</h3>
        <form action="<?php echo e(route('installations.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Kode Instalasi</label>
            <input type="text" name="code" placeholder="HG-NFT-02" required>

            <label>Nama Instalasi</label>
            <input type="text" name="name" placeholder="Meja NFT Pakcoy" required>

            <label>Tipe Sistem</label>
            <select name="system_type" required>
                <option value="NFT">NFT</option>
                <option value="Dutch Bucket">Dutch Bucket</option>
            </select>

            <label>Zona Greenhouse</label>
            <input type="text" name="zone" value="Greenhouse Utama" required>

            <label>Kapasitas Lubang Tanam</label>
            <input type="number" name="plant_capacity" value="150" min="1" required>

            <label>Tanaman Aktif</label>
            <input type="number" name="active_plants" value="120" min="0" required>

            <label>Volume Tangki (Liter)</label>
            <input type="number" name="tank_volume_liters" value="250" min="10" required>

            <label>Status</label>
            <input type="text" name="status" value="Aktif" required>

            <button type="submit" class="btn">Simpan Instalasi</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Instalasi Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode &amp; Nama</th>
                    <th>Sistem</th>
                    <th>Populasi / Tangki</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <strong><?php echo e($inst->code); ?></strong><br>
                            <?php echo e($inst->name); ?> (<?php echo e($inst->zone); ?>)
                        </td>
                        <td><span class="badge"><?php echo e($inst->system_type); ?></span></td>
                        <td><?php echo e($inst->active_plants); ?>/<?php echo e($inst->plant_capacity); ?> • <?php echo e($inst->tank_volume_liters); ?>L</td>
                        <td>
                            <form action="<?php echo e(route('installations.update', $inst)); ?>" method="POST" class="inline-form" style="margin-bottom:6px;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <input type="hidden" name="code" value="<?php echo e($inst->code); ?>">
                                <input type="hidden" name="name" value="<?php echo e($inst->name); ?>">
                                <input type="hidden" name="system_type" value="<?php echo e($inst->system_type); ?>">
                                <input type="hidden" name="zone" value="<?php echo e($inst->zone); ?>">
                                <input type="hidden" name="plant_capacity" value="<?php echo e($inst->plant_capacity); ?>">
                                <input type="number" name="active_plants" value="<?php echo e($inst->active_plants); ?>" min="0" style="width:72px;">
                                <input type="hidden" name="tank_volume_liters" value="<?php echo e($inst->tank_volume_liters); ?>">
                                <input type="hidden" name="status" value="<?php echo e($inst->status); ?>">
                                <button type="submit" class="btn">Update</button>
                            </form>
                            <form action="<?php echo e(route('installations.destroy', $inst)); ?>" method="POST" class="inline-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4">Tidak ada data instalasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\final webdesign\pbo-laravel-11-hidroponik\resources\views/installations/index.blade.php ENDPATH**/ ?>