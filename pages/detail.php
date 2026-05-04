<?php
include "../config/db.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_GET['id'])){
    echo "<h4 style='color:white'>ID tidak ditemukan</h4>";
    exit;
}

$id = intval($_GET['id']);
$q = mysqli_query($conn,"SELECT * FROM vps WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if(!$data){
    echo "<h4 style='color:white'>Data VPS tidak ditemukan</h4>";
    exit;
}
?>

<style>
/* CONTAINER */
.detail-box {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 20px;
    padding: 25px;
    color: white;
    box-shadow: 0 0 30px rgba(0,0,0,0.5);
}

/* TITLE */
.detail-title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* GRID */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
}

/* ITEM */
.detail-item {
    background: #020617;
    padding: 15px;
    border-radius: 12px;
}

/* LABEL */
.detail-label {
    font-size: 12px;
    color: #94a3b8;
}

/* VALUE */
.detail-value {
    font-size: 16px;
    font-weight: 500;
    margin-top: 5px;
}

/* STATUS */
.badge-running {
    background: #16a34a;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
}

.badge-stop {
    background: #475569;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
}

/* DOMAIN LINK */
.domain-link {
    color: #38bdf8;
    text-decoration: none;
}

.domain-link:hover {
    color: #0ea5e9;
}

/* BUTTON */
.btn-back {
    background: #334155;
    border: none;
    color: white;
    padding: 8px 18px;
    border-radius: 10px;
    text-decoration: none;
}

.btn-back:hover {
    background: #475569;
}

/* ACTION */
.action-box {
    margin-top: 25px;
    display: flex;
    gap: 10px;
}

.btn-stop {
    background: #ef4444;
    border: none;
    color: white;
    padding: 8px 18px;
    border-radius: 10px;
}

.btn-start {
    background: #22c55e;
    border: none;
    color: white;
    padding: 8px 18px;
    border-radius: 10px;
}
</style>

<div class="detail-box">

<div class="detail-title">📦 Detail VPS</div>

<div class="detail-grid">

    <div class="detail-item">
        <div class="detail-label">Nama Container</div>
        <div class="detail-value"><?= $data['nama'] ?></div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Domain</div>
        <div class="detail-value">
            <a href="http://<?= $data['domain'] ?>" target="_blank" class="domain-link">
                <?= $data['domain'] ?>
            </a>
        </div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Port</div>
        <div class="detail-value"><?= $data['port'] ?></div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Status</div>
        <div class="detail-value">
            <?php if($data['status']=="Running"){ ?>
                <span class="badge-running">● Running</span>
            <?php } else { ?>
                <span class="badge-stop">● Stopped</span>
            <?php } ?>
        </div>
    </div>

</div>

<!-- ACTION -->
<div class="action-box">

<a href="api/control_vps.php?action=start&id=<?= $data['id'] ?>" 
class="btn-start">Start</a>

<a href="api/control_vps.php?action=stop&id=<?= $data['id'] ?>" 
class="btn-stop"
onclick="return confirm('Stop VPS?')">Stop</a>

<a href="index.php?page=dashboard" class="btn-back">← Kembali</a>

</div>

</div>
