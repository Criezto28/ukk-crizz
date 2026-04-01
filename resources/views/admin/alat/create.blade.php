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
        @csrf
        <input name="nama_alat" placeholder="Nama Alat"><br>
        <input name="jumlah" placeholder="Jumlah Alat"><br>

        <select name="kategori_id">
            @foreach ($kategori as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>

        <button type="submit">Simpan</button>
    </form>
    
</body>

</html>