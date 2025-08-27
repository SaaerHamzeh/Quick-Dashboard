<?php
$connection = new mysqli("localhost", "root", "", "quick");

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $FireStation_id = isset($_POST['FireStation_id']) ? (int)$_POST['FireStation_id'] : 0;

    if ($FireStation_id === 0) {
        echo json_encode(["error" => "Invalid firestation ID"]);
        exit();
    }

    $query = "SELECT FireStation_name, Number_of_firetrucks, FireStation_address, latitude, longitude FROM firestations WHERE FireStation_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $FireStation_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "Firestation not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$connection->close();
?>
