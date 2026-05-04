<?php
include "../config/db.php";

$action = $_GET['action'];
$id = intval($_GET['id']);

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM vps WHERE id='$id'"));

if(!$data){
    die("VPS tidak ditemukan!");
}

$nama = $data['nama'];

// =======================
// START
// =======================
if($action == "start"){
    shell_exec("docker start $nama");

    mysqli_query($conn,"UPDATE vps SET status='Running' WHERE id='$id'");
}

// =======================
// STOP
// =======================
if($action == "stop"){
    shell_exec("docker stop $nama");

    mysqli_query($conn,"UPDATE vps SET status='Stopped' WHERE id='$id'");
}

// =======================
// DELETE
// =======================
if($action == "delete"){
    shell_exec("docker rm -f $nama");

    mysqli_query($conn,"DELETE FROM vps WHERE id='$id'");
}

// =======================
// REDIRECT (FIX DI SINI)
// =======================
header("Location: ../index.php?page=vps");
exit;
