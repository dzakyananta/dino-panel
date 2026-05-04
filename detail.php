<?php
include "../config/db.php";

// VALIDASI ID
if(!isset($_GET['id'])){
    echo "<h4 style='color:white'>ID tidak ditemukan</h4>";
    exit;
}

$id = intval($_GET['id']);

// AMBIL DATA
$q = mysqli_query($conn,"SELECT * FROM vps WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

// CEK DATA
if(!$data){
    echo "<h4 style='color:white'>Data VPS tidak ditemukan</h4>";
    exit;
}
?>

<div style="background:#0f172a; padding:25px; border-radius:15px; color:white;">

<h3 style="margin-bottom:20px;">Detail VPS</h3>

<div style="margin-bottom:15px;">
<strong>Nama VPS</strong><br>
<?= $data['nama'] ?>
</div>

<div style="margin-bottom:15px;">
<strong>Domain</strong><br>
<a href="http://<?= $data['domain'] ?>" target="_blank" style="color:#38bdf8;">
<?= $data['domain'] ?>
</a>
</div>

<div style="margin-bottom:15px;">
<strong>Port</strong><br>
<?= $data['port'] ?>
</div>

<div style="margin-bottom:15px;">
<strong>Status</strong><br>

<?php if($data['status']=="Running"){ ?>
<span style="color:#22c55e;">● Running</span>
<?php } else { ?>
<span style="color:#64748b;">● Stopped</span>
<?php } ?>

</div>

<a href="index.php?page=dashboard" 
style="background:#334155; padding:8px 15px; border-radius:8px; color:white; text-decoration:none;">
← Kembali
</a>

</div>
