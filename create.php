<?php
session_start();

// ถ้ายังไม่ได้ Login ให้เด้งกลับไปหน้า login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : "guest";

// จำลองการบันทึกข้อมูลเมื่อกดปุ่ม Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // โค้ดสำหรับบันทึกลง Database (INSERT INTO activities...) จะอยู่ตรงนี้
    // ...
    
    // แจ้งเตือนและเด้งกลับไปหน้าแรก
    echo "<script>
            alert('🎉 สร้างกิจกรรมใหม่สำเร็จแล้ว!');
            window.location.href = 'home.php';
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Activity — UniLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* ── CSS โครงสร้างหลัก ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --pink: #E91E8C; --pink-dark: #C0166F;
      --text-main: #1a1a2e; --text-sec: #666;
      --border: #E8E8E8; --gray-bg: #F5F5F5;
      --sidebar-w: 240px; --header-h: 70px;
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
    
    .topbar { background: #fff; display: flex; align-items: center; padding: 0 28px; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100; font-family: 'Prompt', sans-serif; font-weight: 700; font-size: 18px; }
    
    .main-content { padding: 40px; display: flex; justify-content: center; }
    .fade-up { animation: fadeUp .4s ease; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    /* ── CSS สำหรับหน้า Create ── */
    .create-container { background: #fff; border-radius: 20px; padding: 40px; width: 100%; max-width: 700px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .create-header { text-align: center; margin-bottom: 30px; }
    .create-header h2 { font-family: 'Prompt', sans-serif; font-size: 26px; color: var(--text-main); margin-bottom: 5px; }
    .create-header p { color: var(--text-sec); font-size: 15px; }

    .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
    .form-group { flex: 1; }
    .form-group label { display: block; font-family: 'Prompt', sans-serif; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: var(--text-main); }
    .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px; font-family: 'Sarabun', sans-serif; font-size: 15px; transition: 0.2s; outline: none; background: #fafafa; }
    .form-control:focus { border-color: var(--pink); background: #fff; box-shadow: 0 0 0 3px var(--pink-light); }
    textarea.form-control { resize: vertical; min-height: 100px; }
    
    .color-picker-wrapper { display: flex; align-items: center; gap: 10px; }
    input[type="color"] { width: 50px; height: 50px; border: none; border-radius: 10px; cursor: pointer; padding: 0; background: transparent; }
    input[type="color"]::-webkit-color-swatch-wrapper { padding: 0; }
    input[type="color"]::-webkit-color-swatch { border: none; border-radius: 10px; }

    .btn-submit { width: 100%; background: linear-gradient(135deg, var(--pink), var(--pink-dark)); color: #fff; border: none; padding: 15px; border-radius: 12px; font-family: 'Prompt', sans-serif; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.2s; margin-top: 20px; }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(233,30,140,0.3); }
    .btn-cancel { display: block; text-align: center; margin-top: 15px; color: var(--text-sec); text-decoration: none; font-size: 14px; font-weight: 600; }
    .btn-cancel:hover { color: var(--text-main); }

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
      <a href="home.php" class="sidebar-item"><span class="icon">🏠</span> Home</a>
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
      ➕ สร้างกิจกรรมใหม่ (Post Activity)
    </header>

    <main class="main-content fade-up">
      <div class="create-container">
        
        <div class="create-header">
            <h2>ลงประกาศกิจกรรมใหม่</h2>
            <p>กรอกรายละเอียดกิจกรรมของคุณเพื่อให้เพื่อนๆ นิสิตได้เข้ามาสมัคร</p>
        </div>

        <form action="create.php" method="POST">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label>ชื่อกิจกรรม / โครงการ (Title)</label>
                <input type="text" class="form-control" name="title" placeholder="เช่น IE CU Hackathon 2026" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>หมวดหมู่ (Category)</label>
                    <select class="form-control" name="category" required>
                        <option value="">-- เลือกหมวดหมู่ --</option>
                        <option value="Camp">🏕️ Camp (ค่าย)</option>
                        <option value="Competition">🏆 Competition (แข่งขัน)</option>
                        <option value="Recruitment">📢 Recruitment (รับสมัครคน)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ผู้จัด (Organizer)</label>
                    <input type="text" class="form-control" name="organizer" placeholder="เช่น คณะวิศวกรรมศาสตร์, ชมรมดนตรี" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ข้อความโลโก้ (Logo Text)</label>
                    <input type="text" class="form-control" name="logo_text" placeholder="ตัวย่อสั้นๆ เช่น IE🔥 หรือ CA" maxlength="8" required>
                </div>
                <div class="form-group">
                    <label>สีธีมของกิจกรรม (Theme Color)</label>
                    <div class="color-picker-wrapper">
                        <input type="color" name="color" value="#E91E8C">
                        <span style="font-size: 13px; color: #666;">คลิกเพื่อเลือกสีพื้นหลังของโลโก้</span>
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px dashed #ddd; margin: 30px 0;">

            <div class="form-row">
                <div class="form-group">
                    <label>ช่วงเวลารับสมัคร (Registration Period)</label>
                    <input type="text" class="form-control" name="regis_date" placeholder="เช่น 1 - 18 Mar 2026" required>
                </div>
                <div class="form-group">
                    <label>วันที่จัดกิจกรรม (Activity Date)</label>
                    <input type="text" class="form-control" name="act_date" placeholder="เช่น 20-22 May 2026" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ค่าธรรมเนียม / ค่าใช้จ่าย (Entry Fee)</label>
                    <input type="text" class="form-control" name="fee" placeholder="เช่น ฟรี, 400 THB / Team" required>
                </div>
                <div class="form-group">
                    <label>สิ่งที่ได้รับ (Benefits)</label>
                    <input type="text" class="form-control" name="benefits" placeholder="เช่น เกียรติบัตร, ชั่วโมงกิจกรรม 10 ชม.">
                </div>
            </div>

            <div class="form-group">
                <label>รายละเอียดเพิ่มเติม (Description)</label>
                <textarea class="form-control" name="description" placeholder="อธิบายเกี่ยวกับกิจกรรม คุณสมบัติผู้สมัคร หรือข้อมูลอื่นๆ..."></textarea>
            </div>

            <button type="submit" class="btn-submit">โพสต์กิจกรรมเลย 🚀</button>
            <a href="home.php" class="btn-cancel">ยกเลิก</a>

        </form>

      </div>
    </main>
  </div>

</body>
</html>