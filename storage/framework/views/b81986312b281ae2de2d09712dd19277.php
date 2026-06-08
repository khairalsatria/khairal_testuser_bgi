<?php $__env->startSection('title', 'Daftar Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>

<h2>Daftar Mahasiswa</h2>

<div class="mb-3">
    <a href="<?php echo e(route('mahasiswa.create')); ?>" class="btn btn-success">+ Tambah Mahasiswa</a>
</div>

<form action="<?php echo e(route('mahasiswa.index')); ?>" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari NIM / Nama / Alamat"
            value="<?php echo e(request('keyword')); ?>"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="<?php echo e(route('mahasiswa.index')); ?>"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($mhs->nim); ?></td>
            <td><?php echo e($mhs->nama); ?></td>
            <td><?php echo e($mhs->alamat); ?></td>
            <td><?php echo e($mhs->kd_prodi); ?></td>
            <td><?php echo e($mhs->prodi->nama_prodi ?? '-'); ?></td>
            <td>
                <a href="<?php echo e(route('mahasiswa.edit', $mhs->nim)); ?>" class="btn btn-warning">Edit</a>
                <form action="<?php echo e(route('mahasiswa.destroy', $mhs->nim)); ?>" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="6" style="text-align:center;padding:20px;color:#999">Belum ada data mahasiswa</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>