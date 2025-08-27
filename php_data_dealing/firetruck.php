<?php

require 'connections.php';
$FireStation_id = $_POST['FIREstation'];
$FireTruck_serial_number = $_POST['firetruckNO'];
$FireTruck_phone_number = $_POST['firetruckphoneNO'];
$FireTruck_status = $_POST['firetruckStatus'];
$FireTruck_id = $_POST['firetruckID'];

if (isset($_POST["firetruck_ADD"])) {

    $sql = "INSERT INTO firetrucks (FireTruck_serial_number,FireTruck_phone_number,FireTruck_status,FireStation_id)
        VALUES ('$FireTruck_serial_number','$FireTruck_phone_number','$FireTruck_status','$FireStation_id')";

    $sql2 = "UPDATE firetrucks AS f
        JOIN firestations AS fs ON f.FireStation_id = fs.FireStation_id 
        SET f.latitude = fs.latitude, f.longitude = fs.longitude;";

    $sql3 = "UPDATE firetrucks, (SELECT @row_number:=0) as init
        SET FireTruck_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE) {
        // echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
}

if (isset($_POST["firetruck_modify"])) {
    $sql =
        "UPDATE firetrucks SET 
            FireTruck_serial_number='$FireTruck_serial_number',
            FireTruck_phone_number='$FireTruck_phone_number',
            FireTruck_status='$FireTruck_status',
            FireStation_id='$FireStation_id'
        WHERE FireTruck_id=$FireTruck_id";

    $sql2 = "UPDATE firetrucks AS f
        JOIN firestations AS fs ON f.FireStation_id = fs.FireStation_id 
        SET f.latitude = fs.latitude, f.longitude = fs.longitude;";

    $sql3 = "UPDATE firetrucks, (SELECT @row_number:=0) as init
        SET FireTruck_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE) {
        // echo "the record updated successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

if (isset($_POST["firetruck_delete"])) {
    $sql = "DELETE FROM firetrucks WHERE FireTruck_id=$FireTruck_id";

    $sql3 = "UPDATE firetrucks, (SELECT @row_number:=0) as init
    SET FireTruck_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
