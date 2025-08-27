<?php
require 'connections.php';

if (isset($_POST["ambulance_ADD"])) {
    $SRCstaion = $_POST['SRCstation'];
    $Ambulance_serial_number = $_POST['AmbulanceNO'];
    $Ambulance_phone_number = $_POST['AmbulancephoneNO'];
    $Ambulance_status = $_POST['AmbulanceStatus'];
    $Ambulance_id = $_POST['AmbulanceID'];

    $sql = "INSERT INTO ambulances (Ambulance_serial_number,Ambulance_phone_number,Ambulance_status,src_center_id)
      VALUES ('$Ambulance_serial_number','$Ambulance_phone_number','$Ambulance_status','$SRCstaion')";

    $sql2 = "UPDATE ambulances AS a
        JOIN src_centers AS s ON a.src_center_id = s.SRC_Center_id
        SET a.latitude = s.latitude, a.longitude = s.longitude;";

    $sql3 = "UPDATE ambulances, (SELECT @row_number:=0) as init
        SET Ambulance_id = @row_number:=@row_number + 1;";

    $sql4 = "UPDATE src_centers AS s SET s.Number_of_ambulances = (
        SELECT COUNT(*) 
        FROM ambulances AS a 
        WHERE a.src_center_id = s.SRC_Center_id);";

    if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE && $conn->query($sql4) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $sql2 . "<br>" . $conn->error;
    }
    $conn->close();
}
else if (isset($_POST["ambulance_modify"])) {
    $SRCstaion = $_POST['SRCstation'];
    $Ambulance_serial_number = $_POST['AmbulanceNO'];
    $Ambulance_phone_number = $_POST['AmbulancephoneNO'];
    $Ambulance_status = $_POST['AmbulanceStatus'];
    $Ambulance_id = $_POST['AmbulanceID'];

    $sql = "UPDATE ambulances SET 
            src_center_id='$SRCstaion',
            Ambulance_serial_number='$Ambulance_serial_number',
            Ambulance_phone_number='$Ambulance_phone_number',
            Ambulance_status='$Ambulance_status'
            WHERE Ambulance_id=$Ambulance_id";

    $sql2 = "UPDATE ambulances AS a
            JOIN src_centers AS s ON a.src_center_id = s.SRC_Center_id
            SET a.latitude = s.latitude, a.longitude = s.longitude;";

    $sql3 = "UPDATE ambulances, (SELECT @row_number:=0) as init
            SET Ambulance_id = @row_number:=@row_number + 1;";


    if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
else if (isset($_POST["ambulance_delete"])) {

    $Ambulance_id = $_POST['AmbulanceID'];

    $sql = "DELETE FROM ambulances WHERE Ambulance_id=$Ambulance_id";

    $sql3 = "UPDATE ambulances, (SELECT @row_number:=0) as init
    SET Ambulance_id = @row_number:=@row_number + 1;";


    if ($conn->query($sql) === TRUE &&  $conn->query($sql3) === TRUE) {
        echo "New record created successfully";
        header("location: http://localhost/dasho/Dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
