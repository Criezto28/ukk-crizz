<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Halaman Login</h1><br>
    <h3>Login</h3>
    <form action="/login" method="post">
        <?php echo csrf_field(); ?>
        <input type="email" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
</body>
</html><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/login.blade.php ENDPATH**/ ?>