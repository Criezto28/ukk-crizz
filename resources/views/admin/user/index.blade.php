<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
</head>

<body>
    <h2>Data User</h2>

    <a href="/admin/user/create">Tambah User</a>
    <a href="/admin">Kembali</a>
    
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->role }}</td>
            <td>
                <a href="/admin/user/edit/{{ $u->id }}">Edit</a>
                <a href="/admin/user/delete/{{ $u->id }}">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>

</html>