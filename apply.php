<?php
session_start();

// 1. เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require_once 'dbconnect.php';

// 2. เช็คว่า Login หรือยัง ถ้ายังให้ไป login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : "guest";

// 3. รับค่า ID กิจกรรมจาก URL (เช่น apply.php?id=1)
$activity_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 4. ข้อมูลจำลองกิจกรรม (ให้ตรงกับที่แสดงในหน้า home.php)
$activities = [
    1 => ['title' => 'IE CU Hackathon', 'logo' => 'IE🔥', 'color' => '#4A0000'],
    2 => ['title' => 'CA-ASE CASE Competition 2026', 'logo' => 'CA ASE', 'color' => '#2C3E50'],
    3 => ['title' => 'FunFeung 25th Summer Camp', 'logo' => '🦁 Camp', 'color' => '#1877F2']
];

$current_act = isset($activities[$activity_id]) ? $activities[$activity_id] : null;

// 5. เมื่อกด Submit ฟอร์ม (บันทึกลง Database)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // รับค่าจากฟอร์ม
    $faculty = $_POST['faculty'];
    $role = $_POST['role'];
    $reason = $_POST['reason'];
    
    // เตรียมคำสั่ง SQL (ใช้ Prepared Statement ป้องกัน Hack)
    $sql = "INSERT INTO applications (user_id, activity_id, faculty, role, reason, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // i = integer (ตัวเลข), s = string (ข้อความ)
        $stmt->bind_param("iisss", $user_id, $activity_id, $faculty, $role, $reason);
        
        if ($stmt->execute()) {
            // บันทึกสำเร็จ แจ้งเตือนและเด้งไปหน้า Dashboard
            echo "<script>
                    alert('🎉 ส่งคำขอสมัครเข้าร่วมกิจกรรมสำเร็จแล้ว! รอการตอบรับจากผู้จัดกิจกรรมนะครับ');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit();
        } else {
            // กรณีบันทึกไม่สำเร็จ
            echo "<script>alert('เกิดข้อผิดพลาด: ไม่สามารถบันทึกข้อมูลได้ (" . $conn->error . ")');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดของระบบฐานข้อมูล');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Apply Activity — UniLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* ── CSS โครงสร้างหลัก (เหมือนหน้าอื่นๆ) ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --pink: #E91E8C; --pink-dark: #C0166F;
      --text-main: #1a1a2e; --text-sec: #666;
      --border: #E8E8E8; --gray-bg: #F5F5F5;
      --sidebar-w: 240px; --header-h: 64px;
    }
    body { font-family: 'Sarabun', sans-serif; background: #F0F2F8; color: var(--text-main); overflow-x: hidden; }
    .app-layout { display: grid; grid-template-columns: var(--sidebar-w) 1fr; grid-template-rows: var(--header-h) 1fr; min-height: 100vh; }

    /* Sidebar */
    .sidebar { grid-row: 1 / 3; background: var(--text-main); display: flex; flex-direction: column; padding: 0 0 20px; position: sticky; top: 0; height: 100vh; }
    .sidebar-logo { display: flex; align-items: center; gap: 10px; padding: 18px 20px 16px; border-bottom: 1px solid rgba(255,255,255,.08); }
    .sidebar-logo-icon { width: 38px; height: 38px; background: linear-gradient(135deg, var(--pink), var(--pink-dark)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-family: 'Prompt', sans-serif; font-size: 13px; font-weight: 800; }
    .sidebar-logo-text { font-family: 'Prompt', sans-serif; font-size: 18px; font-weight: 700; color: #fff; }
    .sidebar-logo-text span { color: var(--pink); }
    .sidebar-section { padding: 16px 16px 6px; font-size: 10px; font-weight: 700; color: rgba(255,255,255,.35); text-transform: uppercase; letter-spacing: 1.5px; }
    .sidebar-item { display: flex; align-items: center; gap: 10px; padding: 10px 20px; cursor: pointer; font-size: 14px; font-weight: 500; color: rgba(255,255,255,.6); border-radius: 10px; margin: 2px 10px; transition: all .18s; text-decoration: none; }
    .sidebar-item:hover { background: rgba(255,255,255,.07); color: #fff; }
    .sidebar-item.active { background: linear-gradient(135deg, var(--pink), var(--pink-dark)); color: #fff; font-weight: 700; }
    
    .sidebar-user { margin-top: auto; display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.08); }
    .sidebar-user-avatar { width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .sidebar-user-name { color: #fff; font-size: 13px; font-weight: 700; }
    .sidebar-logout { font-size: 11px; color: var(--pink); text-decoration: none; font-weight: 600; }
    
    .topbar { background: #fff; display: flex; align-items: center; padding: 0 28px; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100; }
    
    .main-content { padding: 40px; display: flex; justify-content: center; }
    .fade-up { animation: fadeUp .4s ease; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    /* ── CSS สำหรับหน้า Apply ── */
    .apply-container { background: #fff; border-radius: 20px; padding: 40px; width: 100%; max-width: 600px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    
    .act-header { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
    .act-logo { width: 70px; height: 70px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px; font-weight: 800; text-align: center; }
    .act-title h2 { font-family: 'Prompt', sans-serif; font-size: 22px; color: var(--text-main); margin-bottom: 5px; }
    .act-title p { color: var(--text-sec); font-size: 14px; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-family: 'Prompt', sans-serif; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: var(--text-main); }
    .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px; font-family: 'Sarabun', sans-serif; font-size: 15px; transition: 0.2s; outline: none; background: #fafafa; }
    .form-control:focus { border-color: var(--pink); background: #fff; box-shadow: 0 0 0 3px var(--pink-light); }
    
    textarea.form-control { resize: vertical; min-height: 100px; }

    .btn-submit { width: 100%; background: linear-gradient(135deg, var(--pink), var(--pink-dark)); color: #fff; border: none; padding: 14px; border-radius: 10px; font-family: 'Prompt', sans-serif; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.2s; margin-top: 10px; }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(233,30,140,0.3); }
    .btn-cancel { display: block; text-align: center; margin-top: 15px; color: var(--text-sec); text-decoration: none; font-size: 14px; font-weight: 600; }
    .btn-cancel:hover { color: var(--text-main); }
    
    .error-msg { text-align: center; padding: 40px; }
    .error-msg h2 { color: #dc3545; font-family: 'Prompt'; }

  </style>
</head>
<body>

  <div class="app-layout">
    <aside class="sidebar">
      <div class="sidebar-logo">
        <div class="sidebar-logo-icon">UL</div>
        <div class="sidebar-logo-text">Uni<span>Link</span></div>
      </div>
      <div class="sidebar-section">Main Menu</div>
      <a href="home.php" class="sidebar-item"><span class="icon">🏠</span> Home </a>
      <a href="dashboard.php" class="sidebar-item"><span class="icon">📊</span> Dashboard</a>

      <div class="sidebar-user">
        <div class="sidebar-user-avatar">👤</div>
        <div class="sidebar-user-info" style="overflow: hidden;">
            <div class="sidebar-user-name"><?php echo htmlspecialchars($user_name); ?></div>
            <a href="logout.php" class="sidebar-logout">Log out</a>
        </div>
      </div>
    </aside>

    <header class="topbar">
      <div style="font-family: 'Prompt'; font-weight: 700; font-size: 18px;">📝 สมัครเข้าร่วมกิจกรรม</div>
    </header>

    <main class="main-content fade-up">
      <div class="apply-container">
        
        <?php if ($current_act): ?>
            <div class="act-header">
                <div class="act-logo" style="background: <?php echo $current_act['color']; ?>;">
                    <?php echo $current_act['logo']; ?>
                </div>
                <div class="act-title">
                    <h2><?php echo htmlspecialchars($current_act['title']); ?></h2>
                    <p>กรุณากรอกข้อมูลเพื่อส่งคำขอเข้าร่วมกิจกรรม</p>
                </div>
            </div>

            <form action="apply.php?id=<?php echo $activity_id; ?>" method="POST">
                
                <div class="form-group">
                    <label>ชื่อ-นามสกุล</label>
                    <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($user_name); ?>" required readonly style="background: #eee; cursor: not-allowed;">
                    <small style="color: #999; font-size: 12px;">ดึงข้อมูลจากบัญชีของคุณอัตโนมัติ</small>
                </div>

                <div class="form-group">
                    <label>คณะที่กำลังศึกษา</label>
                    <select class="form-control" name="faculty" required>
                        <option value="">-- เลือกคณะ --</option>
                        <option value="วิศวกรรมศาสตร์">วิศวกรรมศาสตร์</option>
                        <option value="อักษรศาสตร์">อักษรศาสตร์</option>
                        <option value="วิทยาศาสตร์">วิทยาศาสตร์</option>
                        <option value="รัฐศาสตร์">รัฐศาสตร์</option>
                        <option value="สถาปัตยกรรมศาสตร์">สถาปัตยกรรมศาสตร์</option>
                        <option value="พาณิชยศาสตร์และการบัญชี">พาณิชยศาสตร์และการบัญชี</option>
                        <option value="นิเทศศาสตร์">นิเทศศาสตร์</option>
                        <option value="อื่นๆ">อื่นๆ</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>ตำแหน่ง/ฝ่ายที่ต้องการสมัคร</label>
                    <input type="text" class="form-control" name="role" placeholder="เช่น Staff ฝ่ายสวัสดิการ, ผู้เข้าร่วมการแข่งขัน" required>
                </div>

                <div class="form-group">
                    <label>ทำไมคุณถึงอยากเข้าร่วมกิจกรรมนี้?</label>
                    <textarea class="form-control" name="reason" placeholder="อธิบายเหตุผลหรือความสนใจของคุณสั้นๆ..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">ยืนยันการสมัคร</button>
                <a href="home.php" class="btn-cancel">ยกเลิกและกลับไปหน้าแรก</a>
            </form>

        <?php else: ?>
            <div class="error-msg">
                <h2>ไม่พบกิจกรรมที่คุณต้องการสมัคร</h2>
                <p style="color: #666; margin-top: 10px;">กรุณาเลือกกิจกรรมจากหน้าแรกใหม่อีกครั้ง</p>
                <a href="home.php" class="btn-cancel" style="margin-top: 30px; color: var(--pink);">← กลับไปหน้าแรก</a>
            </div>
        <?php endif; ?>

      </div>
    </main>
  </div>

</body>
</html>