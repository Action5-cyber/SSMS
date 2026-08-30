const { WebSocketServer } = require('ws');
const wss = new WebSocketServer({ port: 8080 });

// Track active connections
const clients = new Map(); // studentId -> ws
const admins = new Set();  // admin ws connections

wss.on('connection', (ws) => {
    ws.on('message', (message) => {
        try {
            const data = JSON.parse(message);

            // Register Client Type
            if (data.type === 'register_student') {
                clients.set(data.studentId, ws);
                ws.studentId = data.studentId;
            } else if (data.type === 'register_admin') {
                admins.add(ws);
            }
            // Broadcast incoming frame to all connected admins immediately
            else if (data.type === 'frame') {
                const payload = JSON.stringify({
                    studentId: data.studentId,
                    image: data.image
                });

                admins.forEach(adminWs => {
                    if (adminWs.readyState === 1) {
                        adminWs.send(payload);
                    }
                });
            }
        } catch (e) {
            console.error("Frame parse error:", e);
        }
    });

    ws.on('close', () => {
        if (ws.studentId) clients.delete(ws.studentId);
        admins.delete(ws);
    });
});

console.log('🚀 SSMS WebSocket Live Stream Server running on ws://localhost:8080');