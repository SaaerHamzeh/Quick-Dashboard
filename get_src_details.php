<?php
$connection = new mysqli("localhost", "root", "", "quick");

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $src_center_id = isset($_POST['SRC_Center_id']) ? (int)$_POST['SRC_Center_id'] : 0;
    if ($src_center_id === 0) {
        echo json_encode(["error" => "Invalid SRC Center ID"]);
        exit();
    }

    $query = "SELECT SRC_Center_name, SRC_adress,Number_of_ambulances, latitude, longitude FROM src_centers WHERE SRC_Center_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $src_center_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "SRC Center not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$connection->close();
