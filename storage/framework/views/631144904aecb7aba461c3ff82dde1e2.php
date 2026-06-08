<?php $__env->startSection('title', 'Tambah Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>

<h2>Tambah Data Mahasiswa</h2>

<form action="<?php echo e(route('mahasiswa.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <label>NIM <span style="color:red">*</span></label>
    <input type="text" name="nim" maxlength="9" value="<?php echo e(old('nim')); ?>" placeholder="maks 9 karakter" autofocus>
    <?php $__errorArgs = ['nim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Nama <span style="color:red">*</span></label>
    <input type="text" name="nama" maxlength="25" value="<?php echo e(old('nama')); ?>">
    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="30" value="<?php echo e(old('alamat')); ?>">
    <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Program Studi</label>
    <select name="kd_prodi">
        <option value="">-- Pilih Prodi --</option>
        <?php $__currentLoopData = $prodis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prodi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($prodi->kd_prodi); ?>" <?php echo e(old('kd_prodi') == $prodi->kd_prodi ? 'selected' : ''); ?>>
            <?php echo e($prodi->kd_prodi); ?> - <?php echo e($prodi->nama_prodi); ?>

        </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['kd_prodi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/mahasiswa/create.blade.php ENDPATH**/ ?>