<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat</title>
</head>

<body>
    <h2>Daftar Alat</h2>
    <a href="/peminjam">Kembali</a>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Peminjaman</th>
        </tr>

        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($d->nama_alat); ?></td>
            <td><?php echo e($d->jumlah); ?></td>
            <td>
                <a href="/peminjam/store/<?php echo e($d->id); ?>">Pinjam</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/peminjam/create.blade.php ENDPATH**/ ?>