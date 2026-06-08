<?php $__env->startSection('title', 'Daftar Prodi'); ?>
<?php $__env->startSection('content'); ?>

<h2>Daftar Program Studi</h2>

<div class="mb-3">
    <a href="<?php echo e(route('prodi.create')); ?>" class="btn btn-success">+ Tambah Prodi</a>
</div>

<form action="<?php echo e(route('prodi.index')); ?>" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari Kode Prodi / Nama Prodi / Nama Dosen"
            value="<?php echo e(request('keyword')); ?>"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="<?php echo e(route('prodi.index')); ?>"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th>Kode Dosen</th>
            <th>Nama Dosen</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $prodis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->kd_prodi); ?></td>
            <td><?php echo e($p->nama_prodi); ?></td>
            <td><?php echo e($p->kd_dosen); ?></td>
            <td><?php echo e($p->dosen->nama_dosen ?? '-'); ?></td>
            <td>
                <a href="<?php echo e(route('prodi.edit', $p->kd_prodi)); ?>" class="btn btn-warning">Edit</a>
                <form action="<?php echo e(route('prodi.destroy', $p->kd_prodi)); ?>" method="POST"
                      style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="5" style="text-align:center;padding:20px;color:#999">Belum ada data prodi</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/prodi/index.blade.php ENDPATH**/ ?>