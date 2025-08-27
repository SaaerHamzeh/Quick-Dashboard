

<?php

require "C:/xampp/htdocs/Dasho/connections.php";

$Hospital_name = $_POST['hospitalName'];
$Hospital_type = $_POST['hospitalSpecialty'];
$Hospital_location = $_POST['hospitalLocation'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$Hospital_id = $_POST['Hospital_id'];

// إنشاء endpoint لجلب جميع المستخدمين
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM hospitals";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        header('Content-Type: application/json');
        echo json_encode($rows);
    } else {
        echo "0 results";
    }
}

// إنشاء endpoint لإضافة مستخدم جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    $sql = "INSERT INTO hospitals (Hospital_name,Hospital_type,Hospital_location,latitude,longitude)
      VALUES ('$Hospital_name','$Hospital_type','$Hospital_location','$latitude','$longitude')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// إنشاء endpoint لتحديث مستخدم موجود
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // تحديث مستخدم معين بناءً على الـ ID
    // يمكنك تحقيق هذا بقراءة البيانات المرجعية من body الطلب ثم تحديث السجل في قاعدة البيانات
    $sql = "UPDATE hospitals SET 
            Hospital_name='$Hospital_name',
            Hospital_type='$Hospital_type',
            hospital_Location='$Hospital_location',
            latitude='$latitude',
            longitude='$longitude'
      WHERE Hospital_id=$Hospital_id";


    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// إنشاء endpoint لحذف مستخدم
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // حذف مستخدم معين بناءً على الـ ID
    // يمكنك تحقيق هذا بقراءة البيانات المرجعية من body الطلب ثم حذف السجل من قاعدة البيانات
    $sql = "DELETE FROM hospitals WHERE Hospital_id=$Hospital_id";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>
