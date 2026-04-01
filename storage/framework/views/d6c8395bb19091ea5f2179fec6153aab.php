<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat</title>
</head>

<body>
    <h2>Data Alat</h2>

    <a href="/admin/alat/create">Tambah Alat</a>
    <a href="/admin">Kembali</a>


    <table border="1">
        <tr>
            <th>Nama Alat</th>
            <th>Jumlah Alat</th>
            <th>Kategori Alat</th>
            <th>Aksi</th>
        </tr>

        <?php $__currentLoopData = $alat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($a->nama_alat); ?></td>
            <td><?php echo e($a->jumlah); ?></td>
            <td><?php echo e($a->kategori->nama_kategori); ?></td>
            <td>
                <a href="/admin/alat/edit/<?php echo e($a->id); ?>">Edit</a>
                <a href="/admin/alat/delete/<?php echo e($a->id); ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/alat/index.blade.php ENDPATH**/ ?>