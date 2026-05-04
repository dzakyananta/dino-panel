<?php
$conn = new mysqli("localhost","panel","123456","panel_vps");

if ($conn->connect_error) {
    die("Koneksi database gagal");
}
?>
