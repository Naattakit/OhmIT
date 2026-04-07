<?php
// save_activity.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    
    // ตรงนี้ใส่ Code เชื่อมต่อ Database และ INSERT ข้อมูล
    // ตัวอย่าง: mysqli_query($conn, "INSERT INTO activities ...");

    // เมื่อเสร็จแล้วให้ Redirect กลับไปหน้าแรก
    header("Location: index.php?page=home&status=success");
    exit();
}
?>
