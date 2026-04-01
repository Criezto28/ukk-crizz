<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>

<body>
    <h2>Edit User</h2>

    
    <form method="POST" action="/admin/user/update/<?php echo e($user->id); ?>">
        <?php echo csrf_field(); ?>
        <input name="name" value="<?php echo e($user->name); ?>"><br>
        <input name="email" value="<?php echo e($user->email); ?>"><br>

        <select name="role">
            <option value="admin" <?php echo e($user->role=='admin'?'selected':''); ?>>Admin</option>
            <option value="petugas" <?php echo e($user->role=='petugas'?'selected':''); ?>>Petugas</option>
            <option value="peminjam" <?php echo e($user->role=='peminjam'?'selected':''); ?>>Peminjam</option>
        </select>

        <button type="submit">Update</button>
    </form>


</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/user/edit.blade.php ENDPATH**/ ?>