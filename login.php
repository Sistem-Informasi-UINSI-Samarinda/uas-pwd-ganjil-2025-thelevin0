<?php
session_start();
include "config.php";

/* JIKA SUDAH LOGIN */
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($k, "SELECT * FROM guru WHERE username='$u'");
    $d = mysqli_fetch_assoc($q);

    if ($d && $p == $d['password']) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $d['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Guru</title>

    <style>
    /* RESET */
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        height:100vh;
        background:#FFFFFF;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .login-box{
        background:#fff;
        width:350px;
        padding:30px;
        border-radius:6px;
        box-shadow:0 4px 15px rgba(0,0,0,0.15);
        text-align:center;
    }

    .login-box h2{
        margin-bottom:20px;
        color:#333;
    }

    .login-box input{
        width:100%;
        padding:12px;
        margin-bottom:15px;
        border:1px solid #ddd;
        border-radius:4px;
        font-size:14px;
    }

    .login-box button{
        width:100%;
        padding:12px;
        background:#28a745;
        border:none;
        color:#fff;
        font-size:15px;
        font-weight:bold;
        border-radius:4px;
        cursor:pointer;
    }

    .login-box button:hover{
        background:#218838;
    }

    .forgot{
        display:block;
        margin-top:15px;
        font-size:13px;
        color:#999;
        text-decoration:none;
    }

    .forgot:hover{
        text-decoration:underline;
    }

    .error{
        margin-top:15px;
        color:#dc3545;
        font-size:14px;
    }
    </style>

</head>
<body>

<div class="login-box">
    <h2>Login Guru</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">LOGIN</button>
    </form>

    <?php if ($error != "") { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

</div>

</body>
</html>
