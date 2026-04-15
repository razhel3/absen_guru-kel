<?php
$conn = mysqli_connect("localhost", "root", "", "absensi_guru");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>