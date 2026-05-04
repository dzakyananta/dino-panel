<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html>
<head>
<title>Dino Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    background:#0f172a;
    color:white;
    font-family: Arial;
}

.sidebar {
    width:230px;
    height:100vh;
    position:fixed;
    background:#020617;
    padding:20px;
}

.menu-btn {
    display:block;
    padding:10px;
    color:white;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:10px;
    background:#1e293b;
}

.menu-btn:hover {
    background: linear-gradient(90deg,#2563eb,#06b6d4);
}

.content {
    margin-left:250px;
    padding:20px;
}

.card {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius:15px;
    border:none;
    color:white;
}
</style>
</head>

<body>

<div class="sidebar">
    <h3>⚡ Dino Panel</h3>

    <a href="index.php?page=dashboard" class="menu-btn">📊 Dashboard</a>
    <a href="index.php?page=vps" class="menu-btn">📦 VPS</a>
    <a href="index.php?page=create_vps" class="menu-btn">➕ Buat VPS</a>
    <a href="index.php?page=terminal" class="menu-btn">💻 Terminal</a>
    <a href="index.php?page=voucher" class="menu-btn">🎟️ Voucher</a>

    <hr>

    <a href="logout.php" class="menu-btn" style="background:#dc2626;">Logout</a>
</div>

<div class="content">
<?php
if($page == "dashboard"){
    include "pages/dashboard.php";
}
elseif($page == "vps"){
    include "pages/vps.php";
}
elseif($page == "create_vps"){
    include "pages/create_vps.php";
}
elseif($page == "detail"){
    include "pages/detail.php";
}
elseif($page == "terminal"){
    include "pages/terminal.php";
}
elseif($page == "voucher"){
    include "pages/voucher.php";
}
else{
    echo "<h3>Halaman tidak ditemukan</h3>";
}

?>
</div>

</body>
</html>
