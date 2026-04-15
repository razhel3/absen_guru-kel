<!DOCTYPE html>
<html>
<head>
    <title>Tambah Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>➕ Tambah Guru</h2>

    <form method="POST" action="simpan_guru.php">
        <label>NIP</label>
        <input type="text" name="nip" required>

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Mapel</label>
        <input type="text" name="mapel" required>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>