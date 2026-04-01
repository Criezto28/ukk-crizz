<h2>Approval Peminjaman</h2>
<a href="/petugas">Kembali</a>

<table border="1">
    <tr>
        <th>User</th>
        <th>Alat</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->user->name }}</td>
        <td>{{ $d->alat->nama_alat }}</td>
        <td>{{ $d->status }}</td>
        <td>
            <a href="/petugas/approve/{{ $d->id }}">Setujui</a>
            <a href="/petugas/tolak/{{ $d->id }}">Tolak</a>
        </td>
    </tr>
    @endforeach
</table>