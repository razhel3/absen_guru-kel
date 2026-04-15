<?php
include 'koneksi.php';

$id = $_GET['id'];

// Hapus dulu data absensi yang berhubungan
mysqli_query($conn, "DELETE FROM absensi WHERE id_guru='$id'");

// Lalu hapus guru
mysqli_query($conn, "DELETE FROM guru WHERE id_guru='$id'");

header("location:index.php");
?>