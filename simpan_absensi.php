<?php
include 'koneksi.php';

$id_guru = $_POST['id_guru'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status'];

mysqli_query($conn, "INSERT INTO absensi VALUES('', '$id_guru', '$tanggal', '$status')");

header("location:laporan.php");
?>