<?php $__env->startSection('title', 'Tambah Dosen'); ?>
<?php $__env->startSection('content'); ?>

<h2>Tambah Data Dosen</h2>

<form action="<?php echo e(route('dosen.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <label>Kode Dosen <span style="color:red">*</span></label>
    <input type="text" name="kd_dosen" maxlength="6" value="<?php echo e(old('kd_dosen')); ?>" placeholder="maks 6 karakter" autofocus>
    <?php $__errorArgs = ['kd_dosen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Nama Dosen <span style="color:red">*</span></label>
    <input type="text" name="nama_dosen" maxlength="40" value="<?php echo e(old('nama_dosen')); ?>">
    <?php $__errorArgs = ['nama_dosen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="40" value="<?php echo e(old('alamat')); ?>">
    <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo e(route('dosen.index')); ?>" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/dosen/create.blade.php ENDPATH**/ ?>