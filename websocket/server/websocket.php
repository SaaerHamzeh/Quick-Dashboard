<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambulance Tracking</title>
    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc&callback=initMap" async defer></script>

    <style>
        #map {
            height: 80vh;
            width: 100%;
        }
    </style>
</head>

<body>
    <h1>Ambulance Tracking</h1>
    <button id="requestButton">Request Ambulance</button>
    <div id="map"></div>

    <script>
        let map, userMarker, ambulanceMarker, path;
        let pathCoordinates = [];

        // Initialize the map
        const initMap = () => {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: 33.5150,
                    lng: 36.3700
                },
                zoom: 12
            });

            // Place user marker on the map
            userMarker = new google.maps.Marker({
                map: map,
                position: {
                    lat: 33.5268,
                    lng: 36.3622
                },
                title: 'User Location'
            });

            // Initialize the path polyline
            path = new google.maps.Polyline({
                path: pathCoordinates,
                geodesic: true,
                strokeColor: '#FF0000',
                strokeOpacity: 1.0,
                strokeWeight: 2
            });
            path.setMap(map);
        };

        // Update the path with new positions
        const updatePath = (position) => {
            pathCoordinates.push(position);
            path.setPath(pathCoordinates);
            map.panTo(position);
        };

        // Establish WebSocket connection
        const ws = new WebSocket('ws://localhost:8081');

        ws.onopen = () => {
            console.log('Connected to WebSocket server');
        };

        ws.onmessage = (event) => {
            console.log('Message from server: ', event.data);
            const message = JSON.parse(event.data);

            if (message.type === 'ambulance_assigned') {
                const ambulanceLocation = message.ambulance_location;
                ambulanceMarker = new google.maps.Marker({
                    map: map,
                    position: ambulanceLocation,
                    title: 'Ambulance Location',
                    icon: 'http://maps.google.com/mapfiles/ms/icons/ambulance.png'
                });
                updatePath(ambulanceLocation);
            } else if (message.type === 'ambulance_update') {
                const newPosition = message.position;
                ambulanceMarker.setPosition(newPosition);
                updatePath(newPosition);
            } else if (message.error) {
                console.error(`Error: ${message.error}`);
            }
        };

        ws.onclose = () => {
            console.log('Disconnected from WebSocket server');
        };

        ws.onerror = (error) => {
            console.error('WebSocket error: ', error);
        };

        // Handle button click to request an ambulance
        document.getElementById('requestButton').addEventListener('click', () => {
            ws.send(JSON.stringify({
                type: 'request_ambulance',
                location: {
                    lat: 33.526817973328,
                    lng: 36.362206709671
                }
            }));
        });

        window.onload = initMap;
    </script>
</body>

</html>