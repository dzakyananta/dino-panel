<h2>Kelola VPS</h2>

<!-- FORM CREATE -->
<form method="POST" action="api/create_vps.php">
<input type="text" name="nama" placeholder="Nama VPS" required>
<button name="create">Buat VPS</button>
</form>

<br>

<table>
<tr>
<th>Nama</th>
<th>Domain</th>
<th>Port</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
include "config/db.php";
$data = mysqli_query($conn,"SELECT * FROM vps");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['domain'] ?></td>
<td><?= $d['port'] ?></td>

<td>
<span class="badge"><?= $d['status'] ?></span>
</td>

<td>
<a href="api/control.php?id=<?= $d['id'] ?>&action=start">Start</a> |
<a href="api/control.php?id=<?= $d['id'] ?>&action=stop">Stop</a> |
<a href="api/control.php?id=<?= $d['id'] ?>&action=delete">Hapus</a>
</td>
</tr>

<?php } ?>
</table>
