<?php
include "config/koneksi.php";

if(isset($_POST['register'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){
    $error = "Email sudah terdaftar, silakan gunakan email lain.";
} else {
    mysqli_query($conn,"INSERT INTO users (nama,email,password) 
                        VALUES ('$nama','$email','$password')");
    header("Location: login.php");
}

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Sistem POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1);">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow-lg border-0 p-4" 
         style="width:380px; border-radius:20px; background:rgba(255,255,255,0.95);">
        
        <div class="text-center mb-3">
            <h4 class="fw-bold" style="color:#a18cd1;">Daftar Akun Sistem POS</h4>
            <p class="text-muted mb-0" style="font-size:14px;">
                Aplikasi Point Of Sale
            </p>
            <small style="color:#ff758c;">
                Eunike Jenifer Gabriella Ngantung
            </small>
        </div>

        <hr>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button name="register" 
                class="btn w-100 text-white"
                style="background: linear-gradient(90deg,#ff758c,#a18cd1); border:none;">
                Daftar
            </button>
        </form>

        <p class="text-center mt-3 mb-0">
            Sudah punya akun?
            <a href="login.php" class="text-decoration-none" style="color:#a18cd1;">
                Login di sini
            </a>
        </p>

    </div>

</div>

</body>
</html>