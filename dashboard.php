<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard VPS</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #0b1220;
            color: white;
            font-family: Arial;
        }

        .navbar {
            background: #111a2e;
            padding: 10px;
        }

        .container {
            padding: 20px;
        }

        .grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .card {
            background: #111a2e;
            padding: 20px;
            border-radius: 10px;
            flex: 1;
            min-width: 200px;
        }

        h2 {
            margin-bottom: 10px;
        }

        #chart {
            background: #111a2e;
            padding: 10px;
            border-radius: 10px;
        }

        .docker-box {
            background: #111a2e;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        a {
            color: cyan;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="pages/terminal.php">Terminal</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<h1>🚀 VPS Dashboard</h1>

<div class="grid">

    <div class="card">
        <h2>Server Info</h2>
        <p>IP: <span id="ip">Loading...</span></p>
    </div>

    <div class="card">
        <h2>CPU</h2>
        <p id="cpu">Loading...</p>
    </div>

    <div class="card">
        <h2>RAM</h2>
        <p id="ram">Loading...</p>
    </div>

    <div class="card">
        <h2>Disk</h2>
        <p id="disk">Loading...</p>
    </div>

</div>

<br>

<div class="card">
    <h2>📈 CPU Realtime</h2>
    <canvas id="chart"></canvas>
</div>

<div class="docker-box">
    <h2>🐳 Docker Containers</h2>
    <div id="docker">Loading...</div>
</div>

</div>

<script>
let cpuData = [];
let labels = [];

const chart = new Chart(document.getElementById("chart"), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'CPU Load',
            data: cpuData,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true
    }
});

function loadData() {

    // Ambil data system
    fetch('api/system.php')
    .then(res => res.json())
    .then(data => {

        document.getElementById("ip").innerText = data.ip;
        document.getElementById("cpu").innerText = data.cpu;
        document.getElementById("ram").innerText = data.ram_used + " / " + data.ram_total + " MB";
        document.getElementById("disk").innerText = data.disk_used + " / " + data.disk_total + " GB";

        if(cpuData.length > 10){
            cpuData.shift();
            labels.shift();
        }

        cpuData.push(data.cpu);
        labels.push(new Date().toLocaleTimeString());

        chart.update();
    });

    // Ambil data docker
    fetch('docker.php')
    .then(res => res.text())
    .then(data => {
        document.getElementById("docker").innerHTML = data;
    });
}

// refresh tiap 2 detik
setInterval(loadData, 2000);
loadData();
</script>

</body>
</html>
