<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="/mahasiswa/create">Tambah Data</a><br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Domisili</th>
        <th>Ubah</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->nim }}</td>
        <td>{{ $d->domisili }}</td>
        <td>
            <a href="/mahasiswa/{{ $d->id }}/edit">Edit</a>

            <form action="/mahasiswa/{{ $d->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>