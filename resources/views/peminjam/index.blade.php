<h2>Peminjaman Saya</h2>
<a href="/peminjam">Kembali</a>

<table border="1">
<tr>
    <th>Alat</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->alat->nama_alat }}</td>
    <td>{{ $d->tanggal_pinjam }}</td>
    <td>{{ $d->status }}</td>
    <td>Coming Soon</td>
</tr>
@endforeach
</table>