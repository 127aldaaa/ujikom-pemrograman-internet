<?php
session_start();
require 'function.php';

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

$error = ''; 

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = query("SELECT * FROM user WHERE username = '$username'");

    if (!empty($result)) {
        $user = $result[0];
        
        if (password_verify($password, $user["password"])) {
            $_SESSION["login"] = true;
            $_SESSION["username"] = $user["username"];
            
            header("Location: index.php");
            exit;
        } else {
            $error = "salah password"; 
        }
    } else {
        $error = "username salah"; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bs-pink-accent: hotpink; }
        .btn-pink-custom { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: white; }
        .btn-pink-custom:hover { background-color: hotpink; border-color: hotpink; color: white; }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
            <h2 class="text-center mb-4" style="color: var(--bs-pink-accent);">SIMBS Login</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert" style="background-color: pink; border-color: hotpink; color: darkpink;">
                    Username atau Password salah: **<?php echo $error; ?>**
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn btn-pink-custom w-100 mt-2">LOGIN</button>
            </form>
            <p class="mt-3 text-center">Belum punya akun? <a href="register.php" style="color: var(--bs-pink-accent);">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>