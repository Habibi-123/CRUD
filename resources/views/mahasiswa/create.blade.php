<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
</head>
<body>
    <h2>Tambah Data</h2>
    <form action="/mahasiswa" method="POST">
        @csrf

        Nama:<br>
        <input type="text" name="nama"><br>

        NIM:<br>
        <input type="text" name="nim"><br>

        Domisili:<br>
        <input type="text" name="domisili"><br><br>

        <button type="submit">Simpan</button>
    </form>
    
</body>
</html>