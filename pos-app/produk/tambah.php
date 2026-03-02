<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"INSERT INTO produk (nama_produk,harga,stok) 
                        VALUES ('$nama','$harga','$stok')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1); min-height:100vh;">

<div class="container mt-5">

    <div class="card shadow-lg border-0 p-4"
         style="border-radius:20px; background:rgba(255,255,255,0.95); max-width:500px; margin:auto;">

        <h3 class="fw-bold mb-4 text-center" style="color:#a18cd1;">
            Tambah Produk 💗
        </h3>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <button name="simpan" 
                class="btn w-100 text-white"
                style="background: linear-gradient(90deg,#ff758c,#a18cd1); border:none;">
                Simpan
            </button>
        </form>

        <a href="index.php" class="btn btn-secondary mt-3 w-100">
            ← Kembali
        </a>

    </div>

</div>

</body>
</html>