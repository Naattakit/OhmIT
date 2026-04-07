<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. เช็คว่าเป็น Admin หรือไม่
    if ($password === 'aaaaa') {
        $_SESSION['user_id'] = 'admin_01';
        $_SESSION['user_name'] = 'System Admin';
        $_SESSION['role'] = 'admin';
        
        header("Location: index.php"); // ล็อกอินสำเร็จไปหน้าหลัก
        exit();
    } 
    
    // 2. ถ้าไม่ใช่รหัส Admin (กรณี User ทั่วไป)
    // ในที่นี้สมมติให้ผ่านหมดถ้ากรอกอะไรมาก็ได้ (หรือจะเช็คเงื่อนไขอื่นเพิ่มตรงนี้)
    else {
        $_SESSION['user_id'] = 'user_99';
        $_SESSION['user_name'] = 'นิสิต จุฬาฯ';
        $_SESSION['role'] = 'user';
        
        header("Location: index.php");
        exit();
    }
} else {
    // ถ้าพยายามเข้าไฟล์นี้โดยไม่ผ่านฟอร์ม ให้ดีดกลับหน้า Login
    header("Location: login.php");
    exit();
}