<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
</head>

<body>
    <h2>Edit Kategori</h2>

    
    <form method="POST" action="/admin/kategori/update/{{ $data->id }}">
        @csrf
        <input name="nama_kategori" value="{{ $data->nama_kategori }}"><br>

        <button type="submit">Update</button>
    </form>


</body>

</html>