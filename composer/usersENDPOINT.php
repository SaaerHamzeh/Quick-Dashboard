

<?php

require "C:/xampp/htdocs/Dasho/connections.php";

$SRC_Center_name = $_POST['SRC_Center_name'];
$Number_of_ambulances = $_POST['Number_of_ambulances'];
$SRC_adress = $_POST['SRC_adress'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$SRC_center_id = $_POST['SRC_Center_id'];

// إنشاء endpoint لجلب جميع المستخدمين
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM src_centers";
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

    $sql = "INSERT INTO src_centers (SRC_Center_name,Number_of_ambulances,SRC_adress,latitude,longitude)
    VALUES ('$SRC_Center_name','$Number_of_ambulances','$SRC_adress','$latitude','$longitude')";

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
    $sql = "UPDATE src_centers SET 
    SRC_Center_name='$SRC_Center_name',
    Number_of_ambulances='$Number_of_ambulances',
    SRC_adress='$SRC_adress',
    latitude='$latitude',
    longitude='$longitude'
     WHERE SRC_Center_id=$SRC_center_id";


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
    $sql = "DELETE FROM src_centers WHERE SRC_Center_id=$SRC_center_id";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>
