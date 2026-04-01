<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat</title>
</head>

<body>
    <h2>Tambah Alat</h2>

    <form method="POST" action="/admin/alat/store">
        <?php echo csrf_field(); ?>
        <input name="nama_alat" placeholder="Nama Alat"><br>
        <input name="jumlah" placeholder="Jumlah Alat"><br>

        <select name="kategori_id">
            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kategori); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <button type="submit">Simpan</button>
    </form>
    
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/alat/create.blade.php ENDPATH**/ ?>