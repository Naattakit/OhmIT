<?php
session_start();

// เช็คสถานะการ Login
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : "บุคคลทั่วไป";
$user_role = $is_logged_in ? $_SESSION['role'] : "guest";

?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Camp — UniLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    /* ── CSS โครงสร้างหลัก (เหมือนหน้า home เป๊ะ) ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --pink: #E91E8C; --pink-dark: #C0166F; --pink-light: #FFE8F5;
      --text-main: #1a1a2e; --text-sec: #666; --border: #E8E8E8; --gray-bg: #F5F5F5;
      --sidebar-w: 240px; --header-h: 70px;
    }
    body { font-family: 'Sarabun', sans-serif; background: #F0F2F8; color: var(--text-main); overflow-x: hidden; }
    .app-layout { display: grid; grid-template-columns: var(--sidebar-w) 1fr; grid-template-rows: var(--header-h) 1fr; min-height: 100vh; }

    /* Sidebar */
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

    /* Topbar */
    .topbar { background: #fff; display: flex; align-items: center; padding: 0 28px; gap: 16px; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100; }
    .topbar-search { flex: 1; max-width: 480px; display: flex; align-items: center; gap: 10px; background: var(--gray-bg); border-radius: 24px; padding: 10px 18px; }
    .topbar-search input { border: none; outline: none; background: transparent; width: 100%; font-family: 'Sarabun', sans-serif; font-size: 14px; }
    .topbar-post-btn { background: linear-gradient(135deg, var(--pink), var(--pink-dark)); color: #fff; border: none; border-radius: 22px; padding: 10px 20px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.2s; margin-left: auto; }

    /* Main Content */
    .main-content { padding: 30px; }
    .fade-up { animation: fadeUp .4s ease; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    /* ── Category Icons ── */
    .category-wrapper { display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; margin-bottom: 45px; }
    .cat-item { cursor: pointer; display: flex; flex-direction: column; align-items: center; width: 100px; text-decoration: none; }
    .cat-box { width: 90px; height: 90px; border-radius: 28px; display: flex; align-items: center; justify-content: center; font-size: 40px; margin-bottom: 12px; transition: 0.2s; background: #FFE8F5; }
    .cat-item:hover .cat-box { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(233,30,140,0.15); }
    .cat-name { font-size: 14px; text-align: center; font-weight: 500; color: var(--text-sec); transition: 0.2s; }
    .cat-item:hover .cat-name { color: var(--pink); font-weight: 700; }

    /* Active State สำหรับหมวดหมู่ที่ถูกเลือก */
    .cat-item.active .cat-box { background: var(--pink); color: #fff; box-shadow: 0 10px 20px rgba(233,30,140,0.3); transform: translateY(-5px); }
    .cat-item.active .cat-name { color: var(--text-main); font-weight: 700; }

    @media (max-width: 900px) { .sidebar { display: none; } .app-layout { grid-template-columns: 1fr; } .category-wrapper { gap: 20px; } }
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
      <a href="home.php" class="sidebar-item active"><span class="icon">🏠</span> Home </a>
      <a href="dashboard.php" class="sidebar-item"><span class="icon">📊</span> Dashboard <?php if(!$is_logged_in) echo '🔒'; ?></a>


      <div class="sidebar-user">
        <div class="sidebar-user-avatar">👤</div>
        <div class="sidebar-user-info" style="overflow: hidden;">
            <div class="sidebar-user-name"><?php echo htmlspecialchars($user_name); ?></div>
            <?php if($is_logged_in): ?>
                <a href="logout.php" class="sidebar-logout">Log out</a>
            <?php else: ?>
                <a href="login.php" class="sidebar-logout">Log in / Register</a>
            <?php endif; ?>
        </div>
      </div>
    </aside>

    <header class="topbar">
      <div class="topbar-search"><span>🔍</span><input type="text" placeholder="ค้นหากิจกรรมในหมวดหมู่ Camp..."></div>
      <button class="topbar-post-btn" onclick="location.href='<?php echo $is_logged_in ? 'create.php' : 'login.php'; ?>'">➕ สร้างกิจกรรม</button>
    </header>

    <main class="main-content fade-up">
        
        <div class="category-wrapper">
            <a href="camp.php" class="cat-item active">
                <div class="cat-box">🏕️</div>
                <div class="cat-name">Camp</div>
            </a>
            <a href="competition.php" class="cat-item">
                <div class="cat-box">🏆</div>
                <div class="cat-name">Competition</div>
            </a>
            <a href="recruitment.php" class="cat-item">
                <div class="cat-box">📢</div>
                <div class="cat-name">Recruitment</div>
            </a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-family: 'Prompt'; font-size: 22px; font-weight: 700;">🏕️ หมวดหมู่: Camp (ค่าย)</h2>
            <a href="home.php" style="color: var(--pink); text-decoration: none; font-size: 14px; font-weight: 600;">← ดูทั้งหมด (All)</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php
            // แสดงเฉพาะข้อมูล Camp
            $activities = [
                [
                    'id' => 3,
                    'title' => 'FunFeung 25th Summer Camp',
                    'logo' => '🦁 Camp', 'color' => '#1877F2',
                    'detail' => [
                        'Registration' => '28 Feb - 5 Mar 2026',
                        'Camp Date' => '15 - 20 Mar 2026',
                        'Entry Fee' => 'Free'
                    ],
                    'date_footer' => '15-20 Mar 2026', 'stars' => 5
                ]
                // สามารถเพิ่มค่ายอื่นๆ ลงใน Array นี้ได้
            ];

            foreach ($activities as $act): ?>
                <div style="background: #fff; border-radius: 25px; padding: 25px; border: 1px solid #eee; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <h3 style="font-family: 'Prompt'; font-size: 18px; font-weight: 700; color: #1a1a2e;"><?php echo $act['title']; ?></h3>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div style="width: 80px; height: 80px; background: <?php echo $act['color']; ?>; 
                                    border-radius: 15px; display: flex; align-items: center; justify-content: center; 
                                    color: #fff; font-size: 14px; font-weight: 800; text-align: center; line-height: 1.2; padding: 10px;">
                            <?php echo $act['logo']; ?>
                        </div>

                        <div style="flex: 1; font-size: 13px; color: #666;">
                            <?php foreach ($act['detail'] as $label => $val): ?>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span style="color: #999;"><?php echo $label; ?></span>
                                    <span style="font-weight: 600; color: #444;"><?php echo $val; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #f5f5f5; margin: 20px 0;">

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 12px; color: #bbb; margin-bottom: 5px;"><?php echo $act['date_footer']; ?></div>
                            <div style="color: #FFB800; font-size: 16px;">
                                ★★★★★
                            </div>
                        </div>
                        <?php if($is_logged_in): ?>
                            <button onclick="location.href='apply.php?id=<?php echo $act['id']; ?>'" style="border: none; background: var(--pink); color: #fff; padding: 10px 35px; border-radius: 20px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 10px rgba(233,30,140,0.3);">APPLY</button>
                        <?php else: ?>
                            <button onclick="location.href='login.php'" style="background: #eee; color: #999; border: none; padding: 10px 25px; border-radius: 20px; font-size: 12px; font-weight: 700; cursor: pointer;">LOGIN TO APPLY</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
  </div>
</body>
</html>