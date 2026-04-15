<?php include 'koneksi.php'; ?>
<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
?>

<?php
// 🔥 Tambahkan ini (WAJIB biar grafik jalan)
$hadir = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Hadir'"));
$izin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Izin'"));
$sakit = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Sakit'"));
$alpa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Alpa'"));
?>
<?php
$limit = 5; // jumlah data per halaman
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Ambil data dengan LIMIT
$data = mysqli_query($conn, "SELECT * FROM absensi 
JOIN guru ON absensi.id_guru = guru.id_guru 
LIMIT $start, $limit");

// Hitung total data
$total = mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi");
$totalData = mysqli_fetch_assoc($total)['total'];
$totalPage = ceil($totalData / $limit);
?>
<div class="pagination">
<?php for($i=1; $i<=$totalPage; $i++){ ?>
    <a href="?page=<?= $i ?>" class="<?= ($i==$page)?'active':'' ?>">
        <?= $i ?>
    </a>
<?php } ?>
</div>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📊 Laporan Absensi Guru</h2>

    <a href="index.php" class="btn">⬅ Kembali</a>

    <form method="GET" style="margin-top:15px;">
    <input type="text" name="cari" placeholder="Cari nama guru..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
    <button type="submit">🔍 Cari</button>
</form>

    <!-- 🔥 WRAPPER GRAFIK -->
    <div class="chart-box">
        <canvas id="myChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            datasets: [{
                label: 'Jumlah Absensi',
                data: [<?= $hadir ?>, <?= $izin ?>, <?= $sakit ?>, <?= $alpa ?>]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
    </script>

    <!-- TABEL -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>
        <p>
            Menampilkan <?= $start+1 ?> sampai <?= min($start+$limit, $totalData) ?> 
            dari <?= $totalData ?> data
        </p>

        <?php
        $no = $start + 1;
        $data = mysqli_query($conn, "SELECT * FROM absensi 
        JOIN guru ON absensi.id_guru = guru.id_guru
        WHERE nama_guru LIKE '%$cari%'
        LIMIT $start, $limit");

        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_guru']; ?></td>
            <td><?= $d['tanggal']; ?></td>
            <td>
                <?php
                if ($d['status'] == "Hadir") {
                    echo "<span class='status-hadir'>Hadir</span>";
                } elseif ($d['status'] == "Izin") {
                    echo "<span class='status-izin'>Izin</span>";
                } elseif ($d['status'] == "Sakit") {
                    echo "<span class='status-sakit'>Sakit</span>";
                } else {
                    echo "<span class='status-alpa'>Alpa</span>";
                }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>