<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medical";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data
$medicalCentersQuery = "SELECT medical_center_location, COUNT(*) as requests FROM AmbulanceRequests GROUP BY medical_center_location";
$monthlyQuery = "SELECT DATE_FORMAT(Request_time, '%Y-%m') as month, COUNT(*) as requests FROM AmbulanceRequests GROUP BY month";
$statusQuery = "SELECT Request_status, COUNT(*) as requests FROM AmbulanceRequests GROUP BY Request_status";

$medicalCentersResult = $conn->query($medicalCentersQuery);
$monthlyResult = $conn->query($monthlyQuery);
$statusResult = $conn->query($statusQuery);

$medicalCenters = [];
$monthlyRequests = [];
$statusRequests = [];

if ($medicalCentersResult->num_rows > 0) {
    while($row = $medicalCentersResult->fetch_assoc()) {
        $medicalCenters[] = $row;
    }
}

if ($monthlyResult->num_rows > 0) {
    while($row = $monthlyResult->fetch_assoc()) {
        $monthlyRequests[] = $row;
    }
}

if ($statusResult->num_rows > 0) {
    while($row = $statusResult->fetch_assoc()) {
        $statusRequests[] = $row;
    }
}

$conn->close();

// Output JSON
header('Content-Type: application/json');
echo json_encode([
    'medicalCenters' => $medicalCenters,
    'monthlyRequests' => $monthlyRequests,
    'statusRequests' => $statusRequests
]);
?>
