<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat</title>
</head>

<body>
    <h2>Daftar Alat</h2>
    <a href="/peminjam">Kembali</a>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Peminjaman</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>{{ $d->nama_alat }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>
                <a href="/peminjam/store/{{ $d->id }}">Pinjam</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>

</html>