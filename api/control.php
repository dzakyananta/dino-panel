<?php
include "../config/db.php";

$id = $_GET['id'];
$action = $_GET['action'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM vps WHERE id='$id'"));
$name = $data['nama'];

if($action == "start"){
    shell_exec("docker start $name");
    mysqli_query($conn,"UPDATE vps SET status='Running' WHERE id='$id'");
}

if($action == "stop"){
    shell_exec("docker stop $name");
    mysqli_query($conn,"UPDATE vps SET status='Stopped' WHERE id='$id'");
}

if($action == "delete"){
    shell_exec("docker rm -f $name");
    mysqli_query($conn,"DELETE FROM vps WHERE id='$id'");
}

header("Location: ../index.php?page=docker");
