<?php
header('Content-Type: application/json');

// CPU
$cpu = sys_getloadavg()[0];

// RAM
$ram = explode("\n", shell_exec("free -m"))[1];
$ram = preg_split('/\s+/', $ram);

// Disk
$total = disk_total_space("/");
$free = disk_free_space("/");

// Output
echo json_encode([
    "cpu"=>$cpu,
    "ram_used"=>$ram[2],
    "ram_total"=>$ram[1],
    "disk_used"=>round(($total-$free)/1073741824,2),
    "disk_total"=>round($total/1073741824,2),
    "ip"=>$_SERVER['SERVER_ADDR']
]);
