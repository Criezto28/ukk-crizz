<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
</head>

<body>
    <h2>Data User</h2>

    <a href="/admin/user/create">Tambah User</a>
    <a href="/admin">Kembali</a>
    
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($u->name); ?></td>
            <td><?php echo e($u->email); ?></td>
            <td><?php echo e($u->role); ?></td>
            <td>
                <a href="/admin/user/edit/<?php echo e($u->id); ?>">Edit</a>
                <a href="/admin/user/delete/<?php echo e($u->id); ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/user/index.blade.php ENDPATH**/ ?>