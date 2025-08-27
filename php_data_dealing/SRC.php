<?php

require 'connections.php';

if (isset($_POST["SRC_ADD"])) {
    $SRC_Center_name = $_POST['SRC_Center_name'];
    $SRC_address = $_POST['SRC_address'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $SRC_center_id = $_POST['SRC_Center_id'];

    $sql = "INSERT INTO src_centers (SRC_Center_name,SRC_adress,latitude,longitude)
        VALUES ('$SRC_Center_name','$SRC_address','$latitude','$longitude')";

    $sql3 = "UPDATE src_centers, (SELECT @row_number:=0) as init
        SET SRC_center_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
} else if (isset($_POST["SRC_modify"])) {
    $SRC_Center_name = $_POST['SRC_Center_name'];
    $SRC_address = $_POST['SRC_address'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $SRC_center_id = $_POST['SRC_Center_id'];

    $sql = "UPDATE src_centers SET 
            SRC_Center_name='$SRC_Center_name',
            SRC_adress='$SRC_address',
            latitude='$latitude',
            longitude='$longitude'
            WHERE SRC_Center_id=$SRC_center_id";

  
    $sql3 = "UPDATE src_centers, (SELECT @row_number:=0) as init
        SET SRC_center_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else if (isset($_POST["SRC_delete"])) {

    $SRC_center_id = $_POST['SRC_Center_id'];

    $sql = "DELETE FROM src_centers WHERE SRC_Center_id=$SRC_center_id";

    $sql3 = "UPDATE src_centers, (SELECT @row_number:=0) as init
         SET SRC_center_id = @row_number:=@row_number + 1;";

    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
