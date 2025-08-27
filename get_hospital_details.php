<?php
$connection = new mysqli("localhost", "root", "", "quick");

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hospital_id = isset($_POST['Hospital_id']) ? (int)$_POST['Hospital_id'] : 0;
    if ($hospital_id === 0) {
        echo json_encode(["error" => "Invalid Hospital ID"]);
        exit();
    }

    $query = "SELECT Hospital_name, Hospital_type, Hospital_location, latitude, longitude FROM hospitals WHERE Hospital_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $hospital_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "Hospital not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$connection->close();
?>
