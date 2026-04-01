<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
</head>

<body>
    <h2>Tambah User</h2>

    <form method="POST" action="/admin/user/store">
        <?php echo csrf_field(); ?>
        <input name="name" placeholder="Nama"><br>
        <input name="email" placeholder="Email"><br>
        <input name="password" placeholder="Password"><br>

        <select name="role">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="peminjam">Peminjam</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
    
</body>

</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/admin/user/create.blade.php ENDPATH**/ ?>