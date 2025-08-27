<?php
$connection = new mysqli("localhost", "root", "", "quick");

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $FireTruck_id = isset($_POST['firetruckID']) ? (int)$_POST['firetruckID'] : 0;
    if ($FireTruck_id === 0) {
        echo json_encode(["error" => "Invalid firetruck ID"]);
        exit();
    }

    $query = "SELECT FireTruck_serial_number, FireTruck_phone_number, FireTruck_status, FireStation_id FROM firetrucks WHERE FireTruck_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $FireTruck_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "Firetruck not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$connection->close();
?>
