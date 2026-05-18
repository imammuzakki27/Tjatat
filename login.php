<?php
session_start();
require_once 'koneksi.php';

$auth = new Auth();
$error = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = $auth->cekLogin($user, $pass);

    if ($data) {
        $_SESSION['user'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        header("Location: app.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Tjatat.</title>
    <style>
        body { background: #000080; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 20px; width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #000080; color: white; border: none; border-radius: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="color: #000080;">Login Tjatat.</h2>
        <?php if($error): ?> <p style="color: red; font-size: 12px;"><?= $error ?></p> <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">MASUK</button>
        </form>
    </div>
</body>
</html>