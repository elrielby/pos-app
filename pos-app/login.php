<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($data);

    if($user && $password == $user['password']){
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1);">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow-lg border-0 p-4" 
         style="width:380px; border-radius:20px; background:rgba(255,255,255,0.95);">
        
        <div class="text-center mb-3">
            <h4 class="fw-bold" style="color:#a18cd1;">Login ke Sistem POS</h4>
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
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button name="login" 
                class="btn w-100 text-white"
                style="background: linear-gradient(90deg,#ff758c,#a18cd1); border:none;">
                Masuk
            </button>
        </form>

        <p class="text-center mt-3 mb-0">
            Belum punya akun?
            <a href="register.php" class="text-decoration-none" style="color:#a18cd1;">
                Daftar di sini
            </a>
        </p>

    </div>

</div>

</body>
</html>