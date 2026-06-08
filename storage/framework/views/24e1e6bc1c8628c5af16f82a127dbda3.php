<?php $__env->startSection('title', 'Daftar Dosen'); ?>
<?php $__env->startSection('content'); ?>

<h2>Daftar Dosen</h2>

<div class="mb-3">
    <a href="<?php echo e(route('dosen.create')); ?>" class="btn btn-success">+ Tambah Dosen</a>
</div>

<form action="<?php echo e(route('dosen.index')); ?>" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari Kode Dosen / Nama / Alamat"
            value="<?php echo e(request('keyword')); ?>"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="<?php echo e(route('dosen.index')); ?>"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Kode Dosen</th>
            <th>Nama Dosen</th>
            <th>Alamat</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($d->kd_dosen); ?></td>
            <td><?php echo e($d->nama_dosen); ?></td>
            <td><?php echo e($d->alamat); ?></td>
            <td>
                <a href="<?php echo e(route('dosen.edit', $d->kd_dosen)); ?>" class="btn btn-warning">Edit</a>
                <form action="<?php echo e(route('dosen.destroy', $d->kd_dosen)); ?>" method="POST"
                      style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="4" style="text-align:center;padding:20px;color:#999">Belum ada data dosen</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/dosen/index.blade.php ENDPATH**/ ?>