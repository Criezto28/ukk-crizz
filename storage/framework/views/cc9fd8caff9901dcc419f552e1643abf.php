<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
</head>

<body>
    <h2>Data Kategori</h2>

    <a href="/admin/kategori/create">Tambah Kategori</a>
    <a href="/admin">Kembali</a>


    <table border="1">
        <tr>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($d-> nama_kategori); ?></td>
            <td>
                <a href="/admin/kategori/edit/<?php echo e($d->id); ?>">Edit</a>
                <a href="/admin/kategori/delete/<?php echo e($d->id); ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/kategori/index.blade.php ENDPATH**/ ?>