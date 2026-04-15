<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Absensi Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📝 Input Absensi Guru</h2>

    <a href="index.php" class="btn">⬅ Kembali</a>

    <form method="POST" action="simpan_absensi.php">

        <label>Pilih Guru</label>
        <select name="id_guru" required>
            <option value="">-- Pilih Guru --</option>
            <?php
            $guru = mysqli_query($conn, "SELECT * FROM guru");
            while ($g = mysqli_fetch_array($guru)) {
                echo "<option value='$g[id_guru]'>$g[nama_guru]</option>";
            }
            ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <label>Status</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option>Hadir</option>
            <option>Izin</option>
            <option>Sakit</option>
            <option>Alpa</option>
        </select>

        <button type="submit">💾 Simpan</button>
        
    </form>
</div>

</body>
</html>