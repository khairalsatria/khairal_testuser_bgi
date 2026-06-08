<?php $__env->startSection('title', 'Tambah Prodi'); ?>
<?php $__env->startSection('content'); ?>

<h2>Tambah Data Program Studi</h2>

<form action="<?php echo e(route('prodi.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <label>Kode Prodi <span style="color:red">*</span></label>
    <input type="text" name="kd_prodi" maxlength="2" value="<?php echo e(old('kd_prodi')); ?>" placeholder="maks 2 karakter" autofocus>
    <?php $__errorArgs = ['kd_prodi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Nama Prodi <span style="color:red">*</span></label>
    <input type="text" name="nama_prodi" maxlength="40" value="<?php echo e(old('nama_prodi')); ?>">
    <?php $__errorArgs = ['nama_prodi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Dosen Pengampu</label>
    <select name="kd_dosen">
        <option value="">-- Pilih Dosen --</option>
        <?php $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($d->kd_dosen); ?>" <?php echo e(old('kd_dosen') == $d->kd_dosen ? 'selected' : ''); ?>>
            <?php echo e($d->kd_dosen); ?> - <?php echo e($d->nama_dosen); ?>

        </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php $__errorArgs = ['kd_dosen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo e(route('prodi.index')); ?>" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/prodi/create.blade.php ENDPATH**/ ?>