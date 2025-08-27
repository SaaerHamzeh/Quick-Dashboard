

<?php

require "C:/xampp/htdocs/Dasho/connections.php";

$FireStation_name = $_POST['firestationName'];
$Number_of_firetrucks = $_POST['numberOfFiretrucks'];
$FireStation_address = $_POST['firestationLocation'];
$latitude = $_POST['firestationlatitude'];
$longitude = $_POST['firestationlongitude'];
$FireStation_id = $_POST['firestationId'];

// إنشاء endpoint لجلب جميع المستخدمين
if ($_SERVER['REQUEST_METHOD'] === 'GET' ) {
    $sql = "SELECT * FROM firestations";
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

    $sql = "INSERT INTO firestations (FireStation_name,Number_of_firetrucks,FireStation_address,latitude,longitude)
      VALUES ('$FireStation_name','$Number_of_firetrucks','$FireStation_address','$latitude','$longitude')";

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
    $sql = "UPDATE firestations SET 
FireStation_name='$FireStation_name',
Number_of_firetrucks='$Number_of_firetrucks',
FireStation_address='$FireStation_address',
latitude='$latitude',
longitude='$longitude'
 WHERE FireStation_id=$FireStation_id";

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
    $sql = "DELETE FROM firestations WHERE FireStation_id=$FireStation_id";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>
