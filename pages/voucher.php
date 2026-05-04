<?php include "../config/db.php"; ?>

<style>
/* =========================
   GLOBAL
========================= */
body {
    background:#0f172a;
    color:white;
}

/* TITLE */
.page-title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* =========================
   CARD
========================= */
.card-box {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 15px;
    padding: 20px;
    color: white;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
}

/* =========================
   INPUT DARK
========================= */
input {
    background:#0f172a !important;
    border:1px solid #1e293b !important;
    color:white !important;
}

input::placeholder {
    color:#64748b;
}

/* =========================
   TABLE DARK
========================= */
.table {
    background: transparent !important;
    color: white !important;
}

.table th {
    color: #94a3b8 !important;
    border-bottom: 1px solid #1e293b !important;
}

.table td {
    border-bottom: 1px solid #1e293b !important;
    color: white !important;
}

/* HOVER */
.table tbody tr:hover {
    background:#1e293b !important;
    transition:0.3s;
}

/* HILANGKAN PUTIH */
table, thead, tbody, tr, td, th {
    background-color: transparent !important;
}

/* =========================
   BADGE
========================= */
.badge-active {
    background:#22c55e;
    padding:5px 12px;
    border-radius:999px;
    font-size:12px;
}

.badge-used {
    background:#ef4444;
    padding:5px 12px;
    border-radius:999px;
    font-size:12px;
}

/* =========================
   BUTTON
========================= */
.btn-add {
    background: linear-gradient(90deg,#06b6d4,#3b82f6);
    border:none;
    color:white;
}

.btn-generate {
    background: linear-gradient(90deg,#f59e0b,#f97316);
    border:none;
    color:white;
}

.btn-del {
    background:#ef4444;
    border:none;
    color:white;
}
</style>

<div class="page-title">🎟️ Manajemen Voucher</div>

<div class="card-box">

<!-- FORM -->
<form method="POST" action="api/voucher.php" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="kode" class="form-control"
        placeholder="Kode (contoh: DINO9999)" required>
    </div>

    <div class="col-md-2">
        <input type="number" name="max_use" class="form-control"
        placeholder="Max Use" value="1">
    </div>

    <div class="col-md-3">
        <button name="add" class="btn btn-add w-100">
            ➕ Tambah
        </button>
    </div>

    <div class="col-md-3">
        <button name="generate" class="btn btn-generate w-100">
            ⚡ Generate 50
        </button>
    </div>

</form>

<!-- TABLE -->
<table class="table table-borderless align-middle">

<thead>
<tr>
<th>Kode</th>
<th>Digunakan</th>
<th>Max</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$q = mysqli_query($conn,"SELECT * FROM kode_aktivasi ORDER BY id DESC");
while($d = mysqli_fetch_assoc($q)){
$status = ($d['used_count'] < $d['max_use']) ? "Aktif" : "Habis";
?>

<tr>

<td><?= $d['kode'] ?></td>
<td><?= $d['used_count'] ?></td>
<td><?= $d['max_use'] ?></td>

<td>
<?php if($status=="Aktif"){ ?>
<span class="badge-active">● Aktif</span>
<?php } else { ?>
<span class="badge-used">● Habis</span>
<?php } ?>
</td>

<td>
<a href="api/voucher.php?delete=<?= $d['id'] ?>"
class="btn btn-del btn-sm"
onclick="return confirm('Hapus kode ini?')">
Hapus
</a>
</td>

</tr>

<?php } ?>
</tbody>

</table>

</div>
