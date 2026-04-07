<?php
session_start();
// ตรวจสอบ Login (ถ้าไม่มี Session ให้กลับไปหน้า login)
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$page = isset($_GET['p']) ? $_GET['p'] : 'dashboard';
$username = $_SESSION['username'];
$position = $_SESSION['position'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anesthesia System - Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-header">
            <img src="img/pt2.png" alt="Logo"> <h5>วิสัญญีบริการ</h5>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="?p=dashboard" class="nav-link <?php echo $page == 'dashboard' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=regis" class="nav-link <?php echo $page == 'regis' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-plus"></i> <span> ลงทะเบียนผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=clinic" class="nav-link <?php echo $page == 'clinic' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house-medical-check"></i> <span> คลินิกดมยา</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=pre-op" class="nav-link <?php echo $page == 'pre-op' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-clipboard-user"></i> <span> การเยี่ยมก่อนผ่าตัด</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=intra-op" class="nav-link <?php echo $page == 'intra-op' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-stethoscopes"></i> <span> ระยะการผ่าตัด</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=pacu" class="nav-link <?php echo $page == 'pacu' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bed-pulse"></i> <span> ห้องพักฟื้น</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="?p=post-op" class="nav-link <?php echo $page == 'post-op' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-check"></i> <span> เยี่ยมหลังผ่าตัด</span>
                </a>
            </li>
        </ul>
        
        <div style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="login.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> <span>ออกจากระบบ</span></a>
        </div>
    </nav>

    <div class="main-wrapper">
        <header class="top-bar">
            <div>
                <span>ยินดีต้อนรับ: <strong><?php echo htmlspecialchars($username); ?></strong></span>
                <span class="badge bg-primary ms-2" style="font-size: 0.7em;"><?php echo $position; ?></span>
            </div>
            <div>
                <i class="fa-regular fa-calendar-days me-2"></i> 
                <?php echo date('d/m/') . (date('Y') + 543); ?>
            </div>
        </header>

        <section class="content-card">
            <?php
            // ระบบ Switch เนื้อหา
            switch ($page) {
                case 'regis':
                    echo "<h2><i class='fa-solid fa-user-plus me-2'></i> ลงทะเบียนผู้ป่วย</h2><hr style='opacity:0.2; margin:20px 0;'>";
                    echo "<p>แสดงตารางรายชื่อผู้ป่วยที่รอเข้ารับบริการวันนี้...</p>";
                    break;
                case 'intra-op':
                    echo "<h2><i class='fa-solid fa-stethoscopes me-2'></i> บันทึกระยะการผ่าตัด</h2><hr style='opacity:0.2; margin:20px 0;'>";
                    echo "<p>แบบฟอร์มบันทึกสัญญาณชีพและวิสัญญีระเบียน...</p>";
                    break;
                default:
                    echo "<h2>Dashboard</h2><hr style='opacity:0.2; margin:20px 0;'>";
                    echo "<h5>สรุปสถิติประจำวัน</h5>";
                    // เพิ่ม UI สรุปตัวเลขได้ที่นี่
                    break;
            }
            ?>
        </section>
    </div>

</body>
</html>