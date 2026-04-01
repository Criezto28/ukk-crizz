<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>

<body>
    <h2>Edit User</h2>

    
    <form method="POST" action="/admin/user/update/{{ $user->id }}">
        @csrf
        <input name="name" value="{{ $user->name }}"><br>
        <input name="email" value="{{ $user->email }}"><br>

        <select name="role">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="petugas" {{ $user->role=='petugas'?'selected':'' }}>Petugas</option>
            <option value="peminjam" {{ $user->role=='peminjam'?'selected':'' }}>Peminjam</option>
        </select>

        <button type="submit">Update</button>
    </form>


</body>

</html>