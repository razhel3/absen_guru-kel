<?php
include 'koneksi.php';

$id = $_POST['id'];
$nip = $_POST['nip'];
$nama = $_POST['nama'];
$mapel = $_POST['mapel'];

mysqli_query($conn, "UPDATE guru 
                     SET nip='$nip',
                         nama_guru='$nama',
                         mapel='$mapel'
                     WHERE id_guru='$id'");

header("location:index.php");
?>