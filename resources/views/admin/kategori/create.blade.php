<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah kategori</title>
</head>

<body>
    <h2>Tambah Kategori</h2>

    <form method="POST" action="/admin/kategori/store">
        @csrf
        <input name="nama_kategori" placeholder="Nama Kategori"><br>

        <button type="submit">Simpan</button>
    </form>
    
</body>

</html>