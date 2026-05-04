<?php
include "config/db.php";

function generateKode($length = 8) {
    return strtoupper(substr(md5(uniqid()), 0, $length));
}

$total = 200;

for($i=0; $i < $total; $i++){

    $kode = generateKode(10);

    mysqli_query($conn, "INSERT IGNORE INTO kode_aktivasi (kode, max_use) 
    VALUES ('$kode', 1)");
}

echo "✅ 200 kode berhasil dibuat!";
?>
