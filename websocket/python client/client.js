document.addEventListener("DOMContentLoaded", () => {
    let map;
    let markers = [];
    let paths = {};
    const socket = new WebSocket('ws://localhost:8080');

    socket.onopen = () => {
        console.log("Connected to the server");
    };

    socket.onmessage = (event) => {
        const data = JSON.parse(event.data);

        if (data.action === 'update_location') {
            updateLocation(data.latitude, data.longitude);
        } else if (data.src_center && data.hospital && data.ambulance && data.team) {
            displayLocations([
                { lat: data.src_center.latitude, lng: data.src_center.longitude, title: 'SRC Center' },
                { lat: data.hospital.latitude, lng: data.hospital.longitude, title: 'Hospital' },
                { lat: data.ambulance.latitude, lng: data.ambulance.longitude, title: 'Ambulance' }
            ]);
        } else if (data.fire_station && data.firetruck) {
            displayLocations([
                { lat: data.fire_station.latitude, lng: data.fire_station.longitude, title: 'Fire Station' },
                { lat: data.firetruck.latitude, lng: data.firetruck.longitude, title: 'Firetruck' }
            ]);
        } else {
            console.log("Received data:", data);
        }
    };

    socket.onerror = (error) => {
        console.error("WebSocket error:", error);
    };

    socket.onclose = () => {
        console.log("Disconnected from the server");
    };

    document.getElementById('requestAmbulance').addEventListener('click', () => {
        const latitude = parseFloat(document.getElementById('latitude').value);
        const longitude = parseFloat(document.getElementById('longitude').value);

        if (!isNaN(latitude) && !isNaN(longitude)) {
            socket.send(JSON.stringify({
                action: 'request_ambulance',
                latitude: latitude,
                longitude: longitude
            }));
        } else {
            alert("Please enter valid coordinates");
        }
    });

    document.getElementById('requestFiretruck').addEventListener('click', () => {
        const latitude = parseFloat(document.getElementById('latitude').value);
        const longitude = parseFloat(document.getElementById('longitude').value);

        if (!isNaN(latitude) && !isNaN(longitude)) {
            socket.send(JSON.stringify({
                action: 'request_firetruck',
                latitude: latitude,
                longitude: longitude
            }));
        } else {
            alert("Please enter valid coordinates");
        }
    });

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: -34.397, lng: 150.644 },
            zoom: 8
        });
    }

    function displayLocations(locations) {
        // Clear previous markers
        markers.forEach(marker => marker.setMap(null));
        markers = [];

        // Clear previous paths
        for (let path in paths) {
            paths[path].setMap(null);
        }
        paths = {};

        // Add new markers
        locations.forEach(location => {
            const marker = new google.maps.Marker({
                position: { lat: location.lat, lng: location.lng },
                map: map,
                title: location.title
            });
            markers.push(marker);
        });

        // Adjust the map to fit all markers
        const bounds = new google.maps.LatLngBounds();
        locations.forEach(location => {
            bounds.extend({ lat: location.lat, lng: location.lng });
        });
        map.fitBounds(bounds);

        // Initialize paths for each type of vehicle
        markers.forEach(marker => {
            if (marker.title === 'Ambulance' || marker.title === 'Firetruck') {
                paths[marker.title] = new google.maps.Polyline({
                    path: [marker.getPosition()],
                    geodesic: true,
                    strokeColor: '#FF0000',
                    strokeOpacity: 1.0,
                    strokeWeight: 2,
                    map: map
                });
            }
        });
    }

    function updateLocation(lat, lng) {
        const position = { lat: parseFloat(lat), lng: parseFloat(lng) };
        if (markers.length > 0) {
            markers[0].setPosition(position);
        } else {
            const marker = new google.maps.Marker({
                position: position,
                map: map
            });
            markers.push(marker);
        }
        map.panTo(position);
    }

    function drawPath(locations) {
        const path = locations.map(loc => ({ lat: parseFloat(loc.lat), lng: parseFloat(loc.lng) }));
        
        if (polyline) {
            polyline.setMap(null); // Remove the old path if exists
        }

        polyline = new google.maps.Polyline({
            path: path,
            geodesic: true,
            strokeColor: '#FF0000',
            strokeOpacity: 1.0,
            strokeWeight: 2
        });

        polyline.setMap(map);
    }

    initMap();
});


