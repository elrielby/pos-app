<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1); min-height:100vh;">

<div class="container mt-5">

    <div class="card shadow-lg border-0 p-4"
         style="border-radius:20px; background:rgba(255,255,255,0.95);">

        <h3 class="fw-bold mb-4" style="color:#a18cd1;">
            Data Produk 💗
        </h3>

        <a href="tambah.php" 
           class="btn mb-3 text-white"
           style="background: linear-gradient(90deg,#ff758c,#a18cd1); border:none;">
           + Tambah Produk
        </a>

        <table class="table table-bordered text-center">
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $row['nama_produk']; ?></td>
                <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <a href="#" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" 
   <a href="hapus.php?id=<?= $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin mau hapus?')">
   Hapus
</a>
</a>
                </td>
            </tr>
            <?php } ?>

        </table>

        <a href="../dashboard.php" class="btn btn-secondary mt-3">
            ← Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>