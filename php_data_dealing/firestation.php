<?php

require 'connections.php';

$FireStation_name = $_POST['firestationName'];
$Number_of_firetrucks = $_POST['numberOfFiretrucks'];
$FireStation_address = $_POST['firestationLocation'];
$latitude = $_POST['firestationlatitude'];
$longitude = $_POST['firestationlongitude'];
$FireStation_id = $_POST['firestationId'];

if (isset($_POST["firestation_ADD"])) {

    $sql = "INSERT INTO firestations (FireStation_name,Number_of_firetrucks,FireStation_address,latitude,longitude)
      VALUES ('$FireStation_name','$Number_of_firetrucks','$FireStation_address','$latitude','$longitude')";

    $sql3 = "UPDATE firestations, (SELECT @row_number:=0) as init
      SET FireStation_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
}

if (isset($_POST["firestation_modify"])) {
    $sql = "UPDATE firestations SET 
FireStation_name='$FireStation_name',
Number_of_firetrucks='$Number_of_firetrucks',
FireStation_address='$FireStation_address',
latitude='$latitude',
longitude='$longitude'
 WHERE FireStation_id=$FireStation_id";


    $sql3 = "UPDATE firestations, (SELECT @row_number:=0) as init
SET FireStation_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

if (isset($_POST["firestation_delete"])) {
    $sql = "DELETE FROM firestations WHERE FireStation_id=$FireStation_id";

    $sql3 = "UPDATE firestations, (SELECT @row_number:=0) as init
    SET FireStation_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
