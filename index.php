<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📚 Data Guru</h2>
    <a href="tambah_guru.php" class="btn">+ Tambah Guru</a>
    <a href="absensi.php" class="btn">Input Absensi</a>
    <a href="laporan.php" class="btn">Laporan</a>

    <table>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Mapel</th>
            <th>aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM guru");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nip']; ?></td>
            <td><?= $d['nama_guru']; ?></td>
            <td><?= $d['mapel']; ?></td>
            <td>
                <a href="edit_guru.php?id=<?= $d['id_guru']; ?>" class="btn">Edit</a>
                <a href="hapus_guru.php?id=<?= $d['id_guru']; ?>" 
                 class="btn"
                 onclick="return confirm('Yakin ingin menghapus data ini?')">
                 Hapus
                
        </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>