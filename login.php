<?php
session_start();
include "config/db.php";

if(isset($_POST['login'])){
    $u = $_POST['user'];
    $p = md5($_POST['pass']);

    $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");

    if(mysqli_num_rows($q)){
        $_SESSION['login'] = true;
        header("Location: index.php");
    } else {
        echo "<script>alert('Login gagal')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex justify-content-center align-items-center" style="height:100vh">

<form method="post" class="card p-4" style="width:300px;background:#1e293b">
<h4 class="text-white">Login Panel</h4>

<input name="user" class="form-control mb-2" placeholder="Username">
<input name="pass" type="password" class="form-control mb-2" placeholder="Password">

<button name="login" class="btn btn-primary w-100">Login</button>
</form>

</body>
</html>
