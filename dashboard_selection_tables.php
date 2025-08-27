<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quick";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, fullname, email,password  FROM admin";
$result = $conn->query($sql);

$sql1 = "SELECT Hospital_id,Hospital_name,Hospital_type,Hospital_location,latitude,longitude FROM hospitals";
$Hospital_result = $conn->query($sql1);

$sql2 = "SELECT SRC_Center_id,SRC_Center_name,Number_of_ambulances,SRC_adress,latitude,longitude FROM src_centers";
$SRC_result = $conn->query($sql2);

$sql3 = "SELECT Ambulance_id,Ambulance_serial_number,Ambulance_phone_number,Ambulance_status,src_center_id,latitude,longitude FROM ambulances";
$Ambulance_result = $conn->query($sql3);

$sql4 = "SELECT FireStation_id,FireStation_name,Number_of_firetrucks,FireStation_address,latitude,longitude FROM firestations";
$firestation_result = $conn->query($sql4);

$sql5 = "SELECT FireTruck_id,FireTruck_serial_number,FireTruck_phone_number,FireTruck_status,FireStation_id,latitude,longitude FROM firetrucks";
$firetruck_result = $conn->query($sql5);

$sql6 = "SELECT id,fullname,phonenumber FROM userlogin";
$user_result = $conn->query($sql6);

$sql7 = "SELECT Request_id, Request_time, Request_status, current_location, user_id, src_center_id, ambulance_id, src_shift_team_id FROM ambulance_requests";
$ambulance_requests = $conn->query($sql7);

$sql8 = "SELECT Request_id, Request_time, Request_status, current_location, user_id, firestation_id, firetruck_id, firestation_shift_team_id FROM firefighting_requests";
$firestation_requests = $conn->query($sql8);