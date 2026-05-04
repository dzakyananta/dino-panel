<?php include "../config/db.php"; ?>

<style>
/* =========================
   GLOBAL DARK
========================= */
body {
    background: #0f172a;
    color: white;
}

/* =========================
   CARD STATS
========================= */
.stat-card {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
}

.stat-card h6 {
    color: #94a3b8;
    font-size: 13px;
}

.stat-card h2 {
    font-weight: bold;
}

/* =========================
   TABLE WRAPPER
========================= */
.table-wrapper {
    background: #0f172a !important;
    border-radius: 15px;
    overflow: hidden;
    padding: 10px;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
}

/* =========================
   TABLE DARK FIX
========================= */
.table {
    background: transparent !important;
    color: white !important;
    margin-bottom: 0;
}

.table th {
    color: #94a3b8 !important;
    border-bottom: 1px solid #1e293b !important;
}

.table td {
    border-bottom: 1px solid #1e293b !important;
    color: white !important; /* FIX TEXT PUTIH */
}

.table tbody tr:hover {
    background: #1e293b !important;
    transition: 0.3s;
}

/* FORCE REMOVE WHITE */
table, thead, tbody, tr, td, th {
    background-color: transparent !important;
}

/* =========================
   BADGE
========================= */
.badge-running {
    background: #16a34a;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
}

.badge-stop {
    background: #475569;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
}

/* =========================
   BUTTON
========================= */
.btn-detail {
    background: #06b6d4 !important;
    border: none;
    color: white !important;
}

.btn-stop {
    background: #ef4444 !important;
    border: none;
    color: white !important;
}

/* =========================
   BOX
========================= */
.info-box {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 15px;
    padding: 20px;
    margin-top: 20px;
}

/* TITLE */
.page-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}
</style>

<div class="page-title">Dashboard</div>

<?php
$total   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM vps"))['jml'];
$running = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM vps WHERE status='Running'"))['jml'];
$user    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM users"))['jml'];
$voucher = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM kode_aktivasi"))['jml'];
?>

<!-- =========================
     CARD STATS
========================= -->
<div class="row g-3">

<div class="col-md-3">
<div class="stat-card">
<h6>TOTAL VPS</h6>
<h2><?= $total ?></h2>
<p style="color:#94a3b8;">Container terdaftar</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>RUNNING</h6>
<h2 style="color:#22c55e;"><?= $running ?></h2>
<p style="color:#94a3b8;">Container aktif</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>TOTAL USER</h6>
<h2><?= $user ?></h2>
<p style="color:#94a3b8;">User terdaftar</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>🎟️ TOTAL VOUCHER</h6>
<h2 style="color:#f59e0b;"><?= $voucher ?></h2>
<p style="color:#94a3b8;">Kode aktivasi tersedia</p>
</div>
</div>

</div>

<!-- =========================
     VPS TABLE
========================= -->
<div class="info-box">

<div class="d-flex justify-content-between align-items-center mb-3">
<h5>VPS Terbaru</h5>

<a href="index.php?page=create_vps" class="btn btn-primary btn-sm">
+ Buat VPS
</a>
</div>

<div class="table-wrapper">
<table class="table table-borderless align-middle">

<thead>
<tr>
<th>Container</th>
<th>Domain</th>
<th>Port</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$q = mysqli_query($conn,"SELECT * FROM vps ORDER BY id DESC LIMIT 5");
while($d = mysqli_fetch_assoc($q)){
?>
<tr>

<td><?= $d['nama'] ?></td>
<td><?= $d['domain'] ?></td>
<td><?= $d['port'] ?></td>

<td>
<?php if($d['status']=="Running"){ ?>
<span class="badge-running">● Running</span>
<?php } else { ?>
<span class="badge-stop">● Stopped</span>
<?php } ?>
</td>

<td>
<a href="index.php?page=detail&id=<?= $d['id'] ?>" 
class="btn btn-detail btn-sm">Detail</a>

<a href="api/control_vps.php?action=stop&id=<?= $d['id'] ?>"
class="btn btn-stop btn-sm"
onclick="return confirm('Stop VPS?')">Stop</a>
</td>

</tr>
<?php } ?>
</tbody>

</table>
</div>

</div>
