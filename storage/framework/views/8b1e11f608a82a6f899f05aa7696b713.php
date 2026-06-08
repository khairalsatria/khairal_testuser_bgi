<?php $__env->startSection('title', 'Edit Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>

<h2>Edit Data Mahasiswa</h2>

<form action="<?php echo e(route('mahasiswa.update', $mhs->nim)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <label>NIM</label>
    <div class="nim-box"><?php echo e($mhs->nim); ?></div>

    <label>Nama <span style="color:red">*</span></label>
    <input type="text" name="nama" maxlength="25" value="<?php echo e(old('nama', $mhs->nama)); ?>" autofocus>
    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-msg"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="30" value="<?php echo e(old('alamat', $mhs->alamat)); ?>">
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
        <option value="<?php echo e($prodi->kd_prodi); ?>"
            <?php echo e(old('kd_prodi', $mhs->kd_prodi) == $prodi->kd_prodi ? 'selected' : ''); ?>>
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
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/mahasiswa/edit.blade.php ENDPATH**/ ?>