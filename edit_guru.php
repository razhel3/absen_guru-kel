<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM guru WHERE id_guru='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>✏ Edit Data Guru</h2>

    <form method="POST" action="update_guru.php">
        <input type="hidden" name="id" value="<?= $d['id_guru']; ?>">

        <label>NIP</label>
        <input type="text" name="nip" value="<?= $d['nip']; ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" value="<?= $d['nama_guru']; ?>" required>

        <label>Mapel</label>
        <input type="text" name="mapel" value="<?= $d['mapel']; ?>" required>

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>