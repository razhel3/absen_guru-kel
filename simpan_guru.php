<?php
include 'koneksi.php';

$nip = $_POST['nip'];
$nama = $_POST['nama'];
$mapel = $_POST['mapel'];

mysqli_query($conn, "INSERT INTO guru VALUES('', '$nip', '$nama', '$mapel')");

header("location:index.php");
?>