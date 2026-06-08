<!DOCTYPE html>
<html>
<head>
    <title>Laporan Query</title>
</head>
<body>

<h2>A. Mahasiswa alamat SURAKARTA</h2>
<table border="1">
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Alamat</th>
</tr>

<?php $__currentLoopData = $a; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($row->nim); ?></td>
    <td><?php echo e($row->nama); ?></td>
    <td><?php echo e($row->alamat); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>B. Mahasiswa Prodi 02</h2>
<table border="1">
<?php $__currentLoopData = $b; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($row->nim); ?></td>
    <td><?php echo e($row->nama); ?></td>
    <td><?php echo e($row->alamat); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>C. Nama Mengandung SRI</h2>
<table border="1">
<?php $__currentLoopData = $c; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($row->nim); ?></td>
    <td><?php echo e($row->nama); ?></td>
    <td><?php echo e($row->alamat); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>D. Nama Mengandung SRI dan Alamat SURAKARTA</h2>
<table border="1">
<?php $__currentLoopData = $d; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($row->nim); ?></td>
    <td><?php echo e($row->nama); ?></td>
    <td><?php echo e($row->alamat); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>E. Alamat SUKOHARJO</h2>
<table border="1">
<tr>
<th>NIM</th>
<th>Nama</th>
<th>Alamat</th>
<th>Prodi</th>
</tr>

<?php $__currentLoopData = $e; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($row->nim); ?></td>
<td><?php echo e($row->nama); ?></td>
<td><?php echo e($row->alamat); ?></td>
<td><?php echo e($row->prodi->nama_prodi ?? '-'); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>F. Prodi Teknik Informatika</h2>
<table border="1">
<?php $__currentLoopData = $f; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($row->nim); ?></td>
<td><?php echo e($row->nama); ?></td>
<td><?php echo e($row->alamat); ?></td>
<td><?php echo e($row->prodi->nama_prodi ?? '-'); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>G. Nama Mengandung SRI</h2>
<table border="1">
<?php $__currentLoopData = $g; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($row->nim); ?></td>
<td><?php echo e($row->nama); ?></td>
<td><?php echo e($row->alamat); ?></td>
<td><?php echo e($row->prodi->nama_prodi ?? '-'); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<hr>

<h2>H. Nama Mengandung SRI dan Teknik Komputer</h2>
<table border="1">
<?php $__currentLoopData = $h; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($row->nim); ?></td>
<td><?php echo e($row->nama); ?></td>
<td><?php echo e($row->alamat); ?></td>
<td><?php echo e($row->prodi->nama_prodi ?? '-'); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

</body>
</html><?php /**PATH D:\New folder\tugas-laravel12\tugas\resources\views/laporan/index.blade.php ENDPATH**/ ?>