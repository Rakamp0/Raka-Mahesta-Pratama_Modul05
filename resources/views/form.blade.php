<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Input Data Mahasiswa</h2>

    <form action="/simpan" method="POST">
        @csrf
        <label for="">Nama: </label><br>
        <input type="text" name="nama"><br><br>

        <label for="">NIM: </label><br>
        <input type="text" name="nim"><br><br>

        <label for="">Jurusan:</label><br>
        <input type="text" name="jurusan"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>