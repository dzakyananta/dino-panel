<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

// =======================
// AMBIL & AMANKAN INPUT
// =======================
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$sub  = isset($_POST['subdomain']) ? trim($_POST['subdomain']) : '';
$kode = isset($_POST['kode']) ? strtoupper(trim($_POST['kode'])) : '';

// =======================
// VALIDASI INPUT
// =======================
if(empty($nama) || empty($sub)){
    die("❌ Nama VPS & Subdomain wajib diisi!");
}

if(empty($kode)){
    die("❌ Kode aktivasi wajib diisi!");
}

// sanitize nama container
$nama = preg_replace('/[^a-zA-Z0-9]/', '-', strtolower($nama));

// sanitize subdomain
$sub = preg_replace('/[^a-z0-9]/', '', strtolower($sub));

if(strlen($sub) < 3){
    die("❌ Subdomain minimal 3 karakter!");
}

$domain = $sub . ".pentester.biz.id";
$port   = rand(2000,9000);

// =======================
// CEK DOMAIN DUPLIKAT
// =======================
$cekDomain = mysqli_query($conn,"SELECT * FROM vps WHERE domain='$domain'");
if(mysqli_num_rows($cekDomain) > 0){
    die("❌ Domain sudah digunakan!");
}

// =======================
// VALIDASI KODE
// =======================
$cek = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM kode_aktivasi WHERE UPPER(kode)='$kode'"));

if(!$cek){
    die("❌ Kode tidak valid!");
}

if($cek['used_count'] >= $cek['max_use']){
    die("❌ Kode sudah habis digunakan!");
}

// =======================
// CREATE DOCKER
// =======================
$cmd = "docker run -d -p $port:80 --name $nama nginx 2>&1";
$output = shell_exec($cmd);

if(!$output){
    die("❌ Docker gagal dijalankan!");
}

// ambil container id (lebih akurat)
$container_id = trim($output);

if(empty($container_id)){
    die("❌ Container gagal dibuat!");
}

// =======================
// BUAT FOLDER VPS
// =======================
$base = "/var/www/vps";

if(!is_dir($base)){
    mkdir($base, 0777, true);
}

$webroot = "$base/$domain";

if(!is_dir($webroot)){
    if(!mkdir($webroot, 0777, true)){
        die("❌ Gagal membuat folder VPS!");
    }
}

// =======================
// BUAT FILE INDEX
// =======================
file_put_contents("$webroot/index.html", "
<h1>🚀 VPS Aktif</h1>
<p>Domain: $domain</p>
<p>Port: $port</p>
");

// =======================
// APACHE CONFIG
// =======================
$conf = "
<VirtualHost *:80>
    ServerName $domain
    DocumentRoot $webroot

    <Directory $webroot>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
";

file_put_contents("/etc/apache2/sites-available/$domain.conf", $conf);

// aktifkan apache
shell_exec("a2ensite $domain.conf 2>&1");
shell_exec("systemctl reload apache2 2>&1");

// =======================
// UPDATE KODE
// =======================
mysqli_query($conn,"
UPDATE kode_aktivasi 
SET used_count = used_count + 1, used_by='$nama'
WHERE UPPER(kode)='$kode'
");

// =======================
// SIMPAN DB
// =======================
mysqli_query($conn,"INSERT INTO vps 
(nama,domain,port,status,container_id)
VALUES ('$nama','$domain','$port','Running','$container_id')");

// =======================
// OUTPUT UI
// =======================
echo "
<div style='background:#0f172a;color:white;padding:20px;border-radius:10px'>
<h2>✅ VPS BERHASIL DIBUAT</h2>

<p><b>🌐 Domain:</b> 
<a href='http://$domain' target='_blank' style='color:#22c55e'>
$domain
</a></p>

<p><b>🔌 Port:</b> $port</p>
<p><b>📦 Container:</b> $nama</p>

<hr>

<p style='color:#22c55e;font-weight:bold;'>🚀 Status: Running</p>
</div>
";
?>
