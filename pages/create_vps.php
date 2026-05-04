<div class="card p-4">

<h4 class="mb-4">🚀 Buat Hosting / VPS</h4>

<form action="api/create_vps.php" method="POST">

<div class="mb-3">
<label>Nama VPS</label>
<input type="text" name="nama" class="form-control" placeholder="contoh: alvin" required>
</div>

<div class="mb-3">
<label>Nama subdomain</label>
<div class="input-group">
<input type="text" name="subdomain" class="form-control" placeholder="namakamu" required>
<span class="input-group-text">.pentester.biz.id</span>
</div>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>WhatsApp</label>
<input type="text" name="whatsapp" class="form-control">
</div>

<div class="mb-3">
<label>Kode Aktivasi</label>
<input type="text" name="kode" class="form-control" placeholder="contoh: DINO0001" required>
</div>

<button class="btn btn-primary w-100">🚀 Buat VPS</button>

</form>
</div>

<style>
.card {
    background: linear-gradient(145deg,#1e293b,#0f172a);
    border-radius: 15px;
    color: white;
}

input {
    background:#0f172a !important;
    border:1px solid #1e293b !important;
    color:white !important;
}

.input-group-text {
    background:#1e293b;
    color:white;
    border:none;
}
</style>
