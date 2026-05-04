const WebSocket = require('ws');
const pty = require('node-pty');

const wss = new WebSocket.Server({ 
    port: 7683,
    host: "0.0.0.0" // INI WAJIB
});

wss.on('connection', function connection(ws) {

    const shell = process.env.SHELL || 'bash';

    const ptyProcess = pty.spawn(shell, [], {
        name: 'xterm-color',
        cols: 80,
        rows: 30,
        cwd: process.env.HOME,
        env: process.env
    });

    ptyProcess.on('data', function (data) {
        ws.send(data);
    });

    ws.on('message', function (msg) {
        ptyProcess.write(msg);
    });

    ws.on('close', function () {
        ptyProcess.kill();
    });
});

console.log("Terminal server running on port 7683");
