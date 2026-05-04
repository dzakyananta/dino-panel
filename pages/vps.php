<?php include "../config/db.php"; ?>

<div class="card p-4">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>📦 Daftar VPS</h5>

        <a href="index.php?page=create_vps" class="btn btn-primary btn-sm">
            + Buat VPS
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-borderless align-middle">
            <thead>
                <tr style="color:#94a3b8;">
                    <th>Nama</th>
                    <th>Domain</th>
                    <th>Port</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($conn,"SELECT * FROM vps");
            while($d = mysqli_fetch_assoc($q)){
            ?>
                <tr class="table-row">
                    <td><strong><?= $d['nama'] ?></strong></td>
                    <td style="color:#38bdf8;"><?= $d['domain'] ?></td>
                    <td><?= $d['port'] ?></td>

                    <td>
                    <?php if($d['status']=="Running"){ ?>
                        <span class="badge bg-success">● Running</span>
                    <?php } else { ?>
                        <span class="badge bg-secondary">● Stopped</span>
                    <?php } ?>
                    </td>

                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="api/control_vps.php?action=start&id=<?= $d['id'] ?>" class="btn btn-success btn-sm">Start</a>
                            <a href="api/control_vps.php?action=stop&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Stop</a>
                            <a href="api/control_vps.php?action=delete&id=<?= $d['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus VPS?')">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<style>
.card {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,0,0,0.4);
}

/* tabel dark */
.table {
    background: transparent;
}

/* hover efek */
.table-row {
    transition: 0.2s;
}
.table-row:hover {
    background: rgba(255,255,255,0.05);
}

/* tombol */
.btn {
    border-radius: 8px;
}

.btn-success {
    background:#16a34a;
    border:none;
}
.btn-warning {
    background:#f59e0b;
    border:none;
    color:black;
}
.btn-danger {
    background:#dc2626;
    border:none;
}
.btn-primary {
    background: linear-gradient(90deg,#2563eb,#06b6d4);
    border:none;
}

/* badge */
.badge {
    font-size: 12px;
    padding: 5px 10px;
}

/* responsive spacing */
td, th {
    padding: 12px !important;
}
</style>
