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

        @foreach($data as $d)
        <tr>
            <td>{{ $d-> nama_kategori }}</td>
            <td>
                <a href="/admin/kategori/edit/{{ $d->id }}">Edit</a>
                <a href="/admin/kategori/delete/{{ $d->id }}">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>

</html>