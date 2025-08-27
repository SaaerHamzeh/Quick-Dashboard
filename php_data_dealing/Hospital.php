<?php

require 'connections.php';

if (isset($_POST["hospital_ADD"])) {
    $Hospital_name = $_POST['hospitalName'];
    $Hospital_type = $_POST['hospitalSpecialty'];
    $Hospital_location = $_POST['hospitalLocation'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $Hospital_id = $_POST['Hospital_id'];

    $sql = "INSERT INTO hospitals (Hospital_name,Hospital_type,Hospital_location,latitude,longitude)
        VALUES ('$Hospital_name','$Hospital_type','$Hospital_location','$latitude','$longitude')";

    $sql3 = "UPDATE hospitals, (SELECT @row_number:=0) as init
        SET Hospital_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
} else if (isset($_POST["hospital_modify"])) {
    $Hospital_name = $_POST['hospitalName'];
    $Hospital_type = $_POST['specialty'];
    $Hospital_location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $Hospital_id = $_POST['Hospital_id'];

    $sql = "UPDATE hospitals SET 
            Hospital_name='$Hospital_name',
            Hospital_type='$Hospital_type',
            hospital_Location='$Hospital_location',
            latitude='$latitude',
            longitude='$longitude'
      WHERE Hospital_id=$Hospital_id";


    $sql3 = "UPDATE hospitals, (SELECT @row_number:=0) as init
        SET Hospital_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else if (isset($_POST["hospital_delete"])) {

    $Hospital_id = $_POST['Hospital_id'];

    $sql = "DELETE FROM hospitals WHERE Hospital_id=$Hospital_id";

    $sql3 = "UPDATE hospitals, (SELECT @row_number:=0) as init
        SET Hospital_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
