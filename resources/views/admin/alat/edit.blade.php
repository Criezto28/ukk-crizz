<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat</title>
</head>

<body>
    <h2>Edit Alat</h2>


    <form method="POST" action="/admin/alat/update/{{ $alat->id }}">
        @csrf
        <input name="nama_alat" value="{{ $alat->nama_alat }}"><br>
        <input name="jumlah" value="{{ $alat->jumlah }}"><br>

        <select name="kategori_id">
            @foreach ($kategori as $k)
            <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
            @endforeach
        </select>

        </select>

        <button type="submit">Update</button>
    </form>


</body>

</html>