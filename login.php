<?php
session_start();
require_once 'config/db.php';
require_once 'classes/User.php';

use Models\User;

if(isset($_POST['login'])) {
    $userObj = new User();
    $result = $userObj->login($_POST['username'], $_POST['password']);
    
    // Point (d): Percabangan (if..else)
    if($result) {
        $_SESSION['user'] = $result;
        if($result['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
    } else {
        $error = "Username atau Password salah";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card p-4" style="width: 400px;">
        <h3>Login Sanggar</h3>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            <a href="index.php" class="btn btn-link w-100">Kembali ke Beranda</a>
        </form>
    </div>
</body>
</html>