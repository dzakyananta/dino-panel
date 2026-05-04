<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>
<style>
body {
    background:#0f172a;
    color:white;
}
.terminal-wrapper {
    background: linear-gradient(145deg,#1e293b,#020617);
    border-radius:15px;
    padding:15px;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
}
.terminal-header {
    font-size:18px;
    font-weight:bold;
    margin-bottom:10px;
}
.terminal-frame {
    width:100%;
    height:600px;
    border:none;
    border-radius:10px;
    background:black;
}
</style>

<script>
// Suppress "Leave site?" popup dari parent page
window.onbeforeunload = null;
Object.defineProperty(window, 'onbeforeunload', {
    configurable: true,
    writable: true,
    value: null
});

// Intercept semua link navigasi agar tidak trigger beforeunload
document.addEventListener('DOMContentLoaded', function() {
    var iframe = document.getElementById('terminal-iframe');
    if (iframe) {
        iframe.addEventListener('load', function() {
            try {
                var iframeWindow = iframe.contentWindow;
                iframeWindow.onbeforeunload = null;
                Object.defineProperty(iframeWindow, 'onbeforeunload', {
                    configurable: true,
                    writable: true,
                    value: null
                });
            } catch(e) {}
        });
    }
});
</script>

<div class="terminal-wrapper">
    <div class="terminal-header">🖥️ Terminal Server</div>
    <iframe
        id="terminal-iframe"
        class="terminal-frame"
        src="/terminal/"
        sandbox="allow-scripts allow-same-origin allow-forms">
    </iframe>
</div>
