<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
</head>

<body>
    <h2>Edit Kategori</h2>

    
    <form method="POST" action="/admin/kategori/update/<?php echo e($data->id); ?>">
        <?php echo csrf_field(); ?>
        <input name="nama_kategori" value="<?php echo e($data->nama_kategori); ?>"><br>

        <button type="submit">Update</button>
    </form>


</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/kategori/edit.blade.php ENDPATH**/ ?>