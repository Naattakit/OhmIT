<?php
$servername = "localhost";
$username = "s68t4"; // หรือ root
$password = "s68t4"; 
$dbname = "s68t4";

// ใช้ try-catch เพื่อดู error ที่ชัดเจนขึ้น (สำหรับ PHP เวอร์ชั่นใหม่)
try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    echo "คัดลอก Error นี้ไปเช็ค: " . $e->getMessage();
    exit();
}
?>