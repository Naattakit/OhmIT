<?php
session_start();
require_once 'dbconnect.php'; // เชื่อมต่อฐานข้อมูล

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';
$isLogin = ($mode === 'login');
$error_msg = "";

// --- ประมวลผลเมื่อมีการกดปุ่ม Submit ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // ในระบบจริงควรใช้ password_hash

    if ($mode === 'register') {
        // LOGIC สำหรับการสมัครสมาชิก
        $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $error_msg = "รหัสผ่านไม่ตรงกัน กรุณาลองใหม่";
        } else {
            // เช็คว่ามีอีเมลนี้ในระบบหรือยัง
            $check_email = $conn->query("SELECT user_id FROM users WHERE email = '$email'");
            if ($check_email->num_rows > 0) {
                $error_msg = "อีเมลนี้ถูกใช้งานไปแล้ว";
            } else {
                $new_id = 'U' . time(); // สร้าง ID แบบง่าย
                $sql = "INSERT INTO users (user_id, user_name, email, password, role) 
                        VALUES ('$new_id', '$user_name', '$email', '$password', 'user')";
                
                if ($conn->query($sql)) {
                    echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ'); window.location.href='login.php?mode=login';</script>";
                } else {
                    $error_msg = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
                }
            }
        }
    } else {
        // LOGIC สำหรับการเข้าสู่ระบบ
        $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['user_name'];
            $_SESSION['role'] = $user['role'];
            
            header("Location: home.php"); // ไปหน้าแรกเมื่อสำเร็จ
            exit();
        } else {
            $error_msg = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login & Register | UniLink</title>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* CSS ชุดเดิมจากที่คุณส่งมา */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --pink: #E91E8C; --pink-dark: #C0166F; --text-main: #1a1a2e; --border: #E8E8E8; }
    body { font-family: 'Sarabun', sans-serif; background: #F0F2F8; overflow-x: hidden; }

    .login-wrap { min-height: 100vh; display: grid; grid-template-columns: 1fr 480px; }
    
    .login-left {
      background: linear-gradient(160deg, var(--pink) 0%, #7B1FA2 100%);
      display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; color: #fff; text-align: center;
    }
    
    .login-right {
      background: #fff; display: flex; align-items: center; justify-content: center; padding: 40px; box-shadow: -10px 0 30px rgba(0,0,0,0.05);
    }
    
    .login-right-inner { width: 100%; max-width: 360px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #444; }
    .form-input { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 15px; transition: 0.3s; }
    .form-input:focus { outline: none; border-color: var(--pink); box-shadow: 0 0 0 4px rgba(233,30,140,0.1); }
    
    .btn-submit { width: 100%; padding: 14px; border: none; border-radius: 10px; background: var(--pink); color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px; }
    .btn-submit:hover { background: var(--pink-dark); transform: translateY(-2px); }
    
    /* สไตล์เพิ่มเติมสำหรับ Error Message */
    .error-box { background: #fff1f1; color: #d32f2f; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #d32f2f; }
  </style>
</head>
<body>

<div class="login-wrap">
  <div class="login-left">
    <div style="font-size: 64px; margin-bottom: 20px;">🎓</div>
    <h1 style="font-family: 'Prompt'; font-size: 42px; font-weight: 800; letter-spacing: -1px; margin-bottom: 10px;">UniLink</h1>
    <p style="font-size: 18px; opacity: 0.9; font-weight: 300;">Chula Activity Hub</p>
  </div>

  <div class="login-right">
    <div class="login-right-inner">
      <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 10px; color: var(--text-main);">
        <?php echo $isLogin ? 'ยินดีต้อนรับกลับมา! 👋' : 'สร้างบัญชีใหม่ ✨'; ?>
      </h2>
      <p style="color: #666; margin-bottom: 30px; font-size: 15px;">
        <?php echo $isLogin ? 'กรุณาเข้าสู่ระบบเพื่อใช้งานระบบ UniLink' : 'สมัครสมาชิกเพื่อเริ่มติดตามกิจกรรมในจุฬาฯ'; ?>
      </p>

      <?php if ($error_msg): ?>
          <div class="error-box">⚠️ <?php echo $error_msg; ?></div>
      <?php endif; ?>

      <form action="" method="POST">
        <?php if (!$isLogin): ?>
          <div class="form-group">
            <label class="form-label">ชื่อ-นามสกุล</label>
            <input type="text" name="user_name" class="form-input" placeholder="ภาษาไทยหรืออังกฤษ" required>
          </div>
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label">อีเมลนิสิต (@chula.ac.th)</label>
          <input type="email" name="email" class="form-input" placeholder="6xxxxxxxxx@chula.ac.th" required>
        </div>
        
        <div class="form-group">
          <label class="form-label">รหัสผ่าน</label>
          <input type="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>

        <?php if (!$isLogin): ?>
          <div class="form-group">
            <label class="form-label">ยืนยันรหัสผ่านอีกครั้ง</label>
            <input type="password" name="confirm_password" class="form-input" placeholder="••••••••" required>
          </div>
        <?php endif; ?>

        <button type="submit" class="btn-submit">
            <?php echo $isLogin ? 'เข้าสู่ระบบ' : 'ลงทะเบียนสมาชิก'; ?>
        </button>
      </form>

      <div style="margin-top:25px; text-align:center; font-size:14px; color: #555;">
        <?php if($isLogin): ?>
          ยังไม่มีบัญชี UniLink? <a href="login.php?mode=register" style="color:var(--pink); font-weight:700; text-decoration:none;">สมัครที่นี่</a>
        <?php else: ?>
          มีบัญชีอยู่แล้ว? <a href="login.php?mode=login" style="color:var(--pink); font-weight:700; text-decoration:none;">เข้าสู่ระบบ</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>