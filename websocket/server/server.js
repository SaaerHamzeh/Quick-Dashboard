const WebSocket = require('ws');

const wss = new WebSocket.Server({ port: 8080 });

wss.on('connection', ws => {

    console.log('Client connected');

    // Handle messages received from clients
    ws.on('message', data => {
        console.log(`the client has sent: ${data}`);
        // ws.send(data.toUpperCase());
    });

    // Send periodic updates to clients
    const interval = setInterval(() => {
        // Generate fake vehicle location data
        const fakeData = {
            vehicleId: '123',
            latitude: 40.7128,
            longitude: -74.0060,
        };
        ws.send(JSON.stringify(fakeData));
    }, 1000);

    // Handle client disconnection

    ws.on('close', () => {
        console.log('Client disconnected');
        clearInterval(interval);
    });

});
