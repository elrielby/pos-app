<?php
session_start();
include "config/koneksi.php";
if(!isset($_SESSION['user'])){
    header("Location: login.php");

}$totalProduk = mysqli_query($conn,"SELECT COUNT(*) as total FROM produk");
$dataProduk = mysqli_fetch_assoc($totalProduk);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1); min-height:100vh;">

<nav class="navbar navbar-expand-lg navbar-dark" 
     style="background: linear-gradient(90deg,#ff758c,#a18cd1);">
  <div class="container">
    <span class="navbar-brand fw-bold">Sistem POS</span>
    <div>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-lg border-0 p-4"
         style="border-radius:20px; background:rgba(255,255,255,0.95);">

        <h3 class="fw-bold" style="color:#a18cd1;">
            Halo, <?= $_SESSION['user']['nama']; ?> 💗
        </h3>
<div class="card p-4 text-center shadow"
     style="max-width:300px; margin:auto; border-radius:20px;
     background: linear-gradient(135deg,#ff758c,#a18cd1); color:white;">
    
    <h5>Total Produk</h5>
    <h2><?= $dataProduk['total']; ?></h2>

</div>
        <p class="text-muted">
            Selamat datang di Dashboard Aplikasi Point Of Sale.
        </p>

        <hr>

        <div class="row text-center mt-4">
            <div class="col-md-6 mb-3">
                <div class="p-4 shadow-sm rounded"
                     style="background:#ffe3ec;">
                    <h5>Total Produk</h5>
                    <h2>0</h2>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-4 shadow-sm rounded"
                     style="background:#e0c3fc;">
                    <h5>Total Transaksi</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>