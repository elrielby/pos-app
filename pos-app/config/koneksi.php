<?php
$conn = mysqli_connect("localhost", "root", "", "pos_gabriel");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>