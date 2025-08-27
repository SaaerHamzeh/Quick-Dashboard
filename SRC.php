<?php

require 'connections.php';

$SRC_Center_name = $_POST['SRC_Center_name'];
$Number_of_ambulances = $_POST['Number_of_ambulances'];
$SRC_adress = $_POST['SRC_adress'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$SRC_center_id = $_POST['SRC_Center_id'];

if (isset($_POST["SRC_ADD"])) {

    $sql = "INSERT INTO src_centers (SRC_Center_name,Number_of_ambulances,SRC_adress,latitude,longitude)
      VALUES ('$SRC_Center_name','$Number_of_ambulances','$SRC_adress','$latitude','$longitude')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("location: Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
}

if (isset($_POST["SRC_modify"])) {
    $sql = "UPDATE src_centers SET 
SRC_Center_name='$SRC_Center_name',
Number_of_ambulances='$Number_of_ambulances',
SRC_adress='$SRC_adress',
latitude='$latitude',
longitude='$longitude'
 WHERE SRC_Center_id=$SRC_center_id";


    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("location: Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

if (isset($_POST["SRC_delete"])) {
    $sql = "DELETE FROM src_centers WHERE SRC_Center_id=$SRC_center_id";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("location: Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
