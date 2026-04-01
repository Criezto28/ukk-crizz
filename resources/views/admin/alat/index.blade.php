<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat</title>
</head>

<body>
    <h2>Data Alat</h2>

    <a href="/admin/alat/create">Tambah Alat</a>
    <a href="/admin">Kembali</a>


    <table border="1">
        <tr>
            <th>Nama Alat</th>
            <th>Jumlah Alat</th>
            <th>Kategori Alat</th>
            <th>Aksi</th>
        </tr>

        @foreach($alat as $a)
        <tr>
            <td>{{ $a->nama_alat }}</td>
            <td>{{ $a->jumlah }}</td>
            <td>{{ $a->kategori->nama_kategori }}</td>
            <td>
                <a href="/admin/alat/edit/{{ $a->id }}">Edit</a>
                <a href="/admin/alat/delete/{{ $a->id }}">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>

</html>