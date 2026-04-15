<?php
include 'koneksi.php';

$id = $_GET['id'];
$tanggal = date('Y-m-d');

// Simpan absensi
mysqli_query($conn, "INSERT INTO absensi 
VALUES(NULL, '$id', '$tanggal', 'Hadir')");

echo "<script>alert('Absensi berhasil!'); 
window.location='index.php';</script>";
?>