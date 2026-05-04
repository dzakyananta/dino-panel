<?php
include "../config/db.php";

// =======================
// TAMBAH MANUAL
// =======================
if(isset($_POST['add'])){
    $kode = strtoupper(trim($_POST['kode']));
    $max  = intval($_POST['max_use']);

    mysqli_query($conn,"
    INSERT INTO kode_aktivasi (kode,max_use,used_count)
    VALUES ('$kode','$max',0)
    ");

    header("Location: ../index.php?page=voucher");
}

// =======================
// GENERATE OTOMATIS
// =======================
if(isset($_POST['generate'])){
    for($i=1; $i<=50; $i++){
        $kode = "DINO" . rand(1000,9999);

        mysqli_query($conn,"
        INSERT INTO kode_aktivasi (kode,max_use,used_count)
        VALUES ('$kode',1,0)
        ");
    }

    header("Location: ../index.php?page=voucher");
}

// =======================
// DELETE
// =======================
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM kode_aktivasi WHERE id='$id'");

    header("Location: ../index.php?page=voucher");
}
