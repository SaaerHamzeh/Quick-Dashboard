
<?php
$connection = new mysqli("localhost", "root", "", "quick");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ambulance_id = isset($_POST['AmbulanceID']) ? (int)$_POST['AmbulanceID'] : 0;
    if ($ambulance_id === 0) {
        echo json_encode(["error" => "Invalid Ambulance ID"]);
        exit();
    }

    $query = "SELECT Ambulance_serial_number, Ambulance_phone_number, Ambulance_status, src_center_id ,latitude, longitude FROM ambulances WHERE Ambulance_id  = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $ambulance_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "Ambulance not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$connection->close();
?>
