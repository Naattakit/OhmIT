<?php
session_start();

// ถ้ายังไม่ได้ Login ให้เด้งกลับไปหน้า login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : "guest";
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard — UniLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* ── CSS โครงสร้างหลัก (เหมือนหน้า Home) ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --pink: #E91E8C; --pink-dark: #C0166F;
      --text-main: #1a1a2e; --text-sec: #666;
      --border: #E8E8E8; --gray-bg: #F5F5F5;
      --sidebar-w: 240px; --header-h: 64px;
    }
    body { font-family: 'Sarabun', sans-serif; background: #F0F2F8; color: var(--text-main); overflow-x: hidden; }
    .app-layout { display: grid; grid-template-columns: var(--sidebar-w) 1fr; grid-template-rows: var(--header-h) 1fr; min-height: 100vh; }

    /* Sidebar & Topbar */
    .sidebar { grid-row: 1 / 3; background: var(--text-main); display: flex; flex-direction: column; padding: 0 0 20px; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .sidebar-logo { display: flex; align-items: center; gap: 10px; padding: 18px 20px 16px; border-bottom: 1px solid rgba(255,255,255,.08); }
    .sidebar-logo-icon { width: 38px; height: 38px; background: linear-gradient(135deg, var(--pink), var(--pink-dark)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-family: 'Prompt', sans-serif; font-size: 13px; font-weight: 800; }
    .sidebar-logo-text { font-family: 'Prompt', sans-serif; font-size: 18px; font-weight: 700; color: #fff; }
    .sidebar-logo-text span { color: var(--pink); }
    .sidebar-section { padding: 16px 16px 6px; font-size: 10px; font-weight: 700; color: rgba(255,255,255,.35); text-transform: uppercase; letter-spacing: 1.5px; }
    .sidebar-item { display: flex; align-items: center; gap: 10px; padding: 10px 20px; cursor: pointer; font-size: 14px; font-weight: 500; color: rgba(255,255,255,.6); border-radius: 10px; margin: 2px 10px; transition: all .18s; text-decoration: none; }
    .sidebar-item:hover { background: rgba(255,255,255,.07); color: #fff; }
    .sidebar-item.active { background: linear-gradient(135deg, var(--pink), var(--pink-dark)); color: #fff; font-weight: 700; box-shadow: 0 4px 14px rgba(233,30,140,.4); }
    .sidebar-user { margin-top: auto; display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.08); }
    .sidebar-user-avatar { width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .sidebar-user-name { color: #fff; font-size: 13px; font-weight: 700; }
    .sidebar-logout { font-size: 11px; color: var(--pink); text-decoration: none; font-weight: 600; }
    
    .topbar { background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 28px; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100; }
    .topbar-title { font-family: 'Prompt', sans-serif; font-size: 18px; font-weight: 700; color: var(--text-main); }
    
    .main-content { padding: 30px; }
    .fade-up { animation: fadeUp .4s ease; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    /* ── CSS สำหรับ Dashboard โดยเฉพาะ ── */
    .dashboard-header { margin-bottom: 30px; }
    .dashboard-header h2 { font-family: 'Prompt', sans-serif; font-size: 28px; font-weight: 700; color: var(--text-main); margin-bottom: 5px; }
    .dashboard-header p { color: var(--text-sec); font-size: 15px; }

    .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
    
    .stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    
    .stat-icon { width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 15px; }
    .stat-num { font-family: 'Prompt', sans-serif; font-size: 36px; font-weight: 800; line-height: 1; margin-bottom: 5px; color: var(--text-main); }
    .stat-lbl { font-size: 14px; font-weight: 600; color: var(--text-sec); }

    /* สีพื้นหลัง Icon แบบไล่เฉด */
    .icon-pink { background: linear-gradient(135deg, #FF9A9E 0%, #FECFEF 100%); color: #E91E8C; }
    .icon-orange { background: linear-gradient(135deg, #FFD200 0%, #F7971E 100%); color: #fff; }
    .icon-blue { background: linear-gradient(135deg, #90F7EC 0%, #32CCBC 100%); color: #00796B; }
    .icon-green { background: linear-gradient(135deg, #ABECD6 0%, #FBED96 100%); color: #2E7D32; }

    /* ส่วนเนื้อหาเพิ่มเติม */
    .content-box { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .content-title { font-family: 'Prompt', sans-serif; font-size: 18px; font-weight: 700; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }

    /* รายการกิจกรรมล่าสุด */
    .recent-list { list-style: none; }
    .recent-item { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px dashed #eee; }
    .recent-item:last-child { border-bottom: none; padding-bottom: 0; }
    .recent-info h4 { font-family: 'Prompt', sans-serif; font-size: 15px; font-weight: 600; color: var(--text-main); }
    .recent-info p { font-size: 13px; color: #888; margin-top: 3px; }
    .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .status-pending { background: #FFF3CD; color: #856404; }
    .status-approved { background: #D4EDDA; color: #155724; }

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
      
      <a href="home.php" class="sidebar-item">
        <span class="icon">🏠</span> Home
      </a>
      <a href="dashboard.php" class="sidebar-item active">
        <span class="icon">📊</span> Dashboard
      </a>
      <a href="chat.php" class="sidebar-item">
  
      </a>

      <?php if ($user_role === 'admin'): ?>
      <div class="sidebar-section" style="color: #FFB800;">Admin Panel</div>
      <a href="admin_panel.php" class="sidebar-item">
        <span class="icon">⚙️</span> Setting
      </a>
      <?php endif; ?>

      <div class="sidebar-user">
        <div class="sidebar-user-avatar">👤</div>
        <div class="sidebar-user-info" style="overflow: hidden;">
            <div class="sidebar-user-name"><?php echo htmlspecialchars($user_name); ?></div>
            <a href="logout.php" class="sidebar-logout">Log out</a>
        </div>
      </div>
    </aside>

    <header class="topbar">
      <div class="topbar-title">ภาพรวมกิจกรรม</div>
      <div class="topbar-actions">
        <button onclick="location.href='home.php'" style="background:var(--gray-bg); border:none; padding:8px 16px; border-radius:20px; font-size:13px; font-weight:600; cursor:pointer;">ค้นหากิจกรรมเพิ่ม 🔍</button>
      </div>
    </header>

    <main class="main-content fade-up">
        
        <div class="dashboard-header">
            <h2>สวัสดี, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
            <p>นี่คือสรุปข้อมูลกิจกรรมและการเข้าร่วมของคุณในระบบ UniLink</p>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon icon-pink">📝</div>
                <div class="stat-num">5</div>
                <div class="stat-lbl">กิจกรรมที่ลงทะเบียน</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-orange">⏳</div>
                <div class="stat-num">2</div>
                <div class="stat-lbl">รอการตอบรับ</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-blue">⏱️</div>
                <div class="stat-num">12</div>
                <div class="stat-lbl">ชั่วโมงกิจกรรมสะสม</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-green">🏆</div>
                <div class="stat-num">3</div>
                <div class="stat-lbl">ประกาศนียบัตร</div>
            </div>
        </div>

        <div class="content-box">
            <div class="content-title">
                กิจกรรมล่าสุดที่คุณสมัคร
                <a href="#" style="font-size: 13px; color: var(--pink); text-decoration: none; font-weight: 600;">ดูทั้งหมด →</a>
            </div>
            <ul class="recent-list">
                <li class="recent-item">
                    <div class="recent-info">
                        <h4>IE CU Hackathon</h4>
                        <p>สมัครเมื่อ: 25 ก.พ. 2026 • ตำแหน่ง: Staff</p>
                    </div>
                    <div class="status-badge status-pending">⏳ รอการตอบรับ</div>
                </li>
                <li class="recent-item">
                    <div class="recent-info">
                        <h4>CA-ASE CASE Competition 2026</h4>
                        <p>สมัครเมื่อ: 20 ก.พ. 2026 • ตำแหน่ง: ผู้เข้าแข่งขัน</p>
                    </div>
                    <div class="status-badge status-approved">✅ ยืนยันแล้ว</div>
                </li>
                <li class="recent-item">
                    <div class="recent-info">
                        <h4>FunFeung 25th Summer Camp</h4>
                        <p>สมัครเมื่อ: 10 ก.พ. 2026 • ตำแหน่ง: พี่ค่าย</p>
                    </div>
                    <div class="status-badge status-approved">✅ ยืนยันแล้ว</div>
                </li>
            </ul>
        </div>

    </main>
  </div>

</body>
</html>