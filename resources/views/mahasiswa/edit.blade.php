<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <h2>Edit Data</h2>
    <form action="/mahasiswa/{{ $data->id }}" method="POST">
        @csrf
        @method('PUT')

        Nama:<br>
        <input type="text" name="nama" value="{{ $data->nama }}"><br>

        NIM:<br>
        <input type="text" name="nim" value="{{ $data->nim }}"><br>

        Domisili:<br>
        <input type="text" name="domisili" value="{{ $data->domisili }}"><br><br>

        <button>Update</button>
    </form>
</body>
</html>