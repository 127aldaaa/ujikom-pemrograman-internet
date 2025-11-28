<?php
session_start();
require 'function.php'; 

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST["register"])) {
    $result = register($_POST); 

    if ($result === "username_exist") {
        $error = "username atau email sudah terdaftar, gunakan yang lain"; 
    } elseif ($result === "password_length") {
        $error = "password harus mengandung minimal 8 karakter"; 
    } elseif ($result > 0) {
        // registrasi berhasil
        echo "<script>alert('Akun berhasil didaftarkan! Silakan login.'); window.location.href = 'login.php';</script>";
        exit;
    } else {
        // gagal insert ke database karena alasan lain
        $error = "Registrasi gagal. Coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bs-pink-accent: hotpink; }
        .btn-pink-custom { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: pink; }
        .btn-pink-custom:hover { background-color: hotpink; border-color: hotpink; color: pink; }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 450px;">
            <h2 class="text-center mb-4" style="color: var(--bs-pink-accent);">SIMBS Register</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert" style="background-color: pink; border-color: pink; color: #721c24;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password (Min. 8 Karakter)</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" name="register" class="btn btn-pink-custom w-100 mt-2">REGISTER</button>
            </form>
            <p class="mt-3 text-center">Sudah punya akun? <a href="login.php" style="color: var(--bs-pink-accent);">Login di sini</a></p>
        </div>
    </div>
</body>
</html>