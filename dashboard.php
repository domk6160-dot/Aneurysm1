<?php
session_start();

// เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "aneurysm registry";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// --- ดึงข้อมูลสถิติ ---
$sql = "SELECT * FROM patients";
$result = $conn->query($sql);

$total = 0;
$count_clipping = 0;
$count_coiling = 0;
$count_ht = 0;
$sub_smoke = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $total++;
        if (isset($row['clipping']) && strtolower($row['clipping']) == 'yes') $count_clipping++;
        if (isset($row['coil_embolization']) && strtolower($row['coil_embolization']) == 'yes') $count_coiling++;
        if (isset($row['ud_ht']) && strtolower($row['ud_ht']) == 'yes') $count_ht++;
        if (isset($row['sub_smoke']) && strtolower($row['sub_smoke']) == 'yes') $sub_smoke++;
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aneurysm Registry - Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- <link rel="stylesheet" href="style.css" -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-color: #3498db;
            --primary-glow: rgba(52, 152, 219, 0.4);
            --sidebar-color: rgba(15, 23, 42, 0.95);
            --content-bg: rgba(255, 255, 255, 0.05);
            --button-color: linear-gradient(135deg, #3498db, #2980b9);
            --button-hover: linear-gradient(135deg, #2980b9, #1f618d);
            --font-main: 'Poppins', 'Sarabun', sans-serif;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

            /* สีสำหรับหมวดหมู่ */
            --color-success: #2ecc71;
            --color-warning: #f1c40f;
            --color-danger: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-main);
            background-image: url('img/pt1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-color: #0f172a;
            /* Fallback color */
            color: #ffffff;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar สไตล์เดิมที่คุ้นเคย แต่เนี้ยบขึ้น */
        .sidebar {
            width: 280px;
            background: var(--sidebar-color);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-header img {
            width: 80px;
            border-radius: 18px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .sidebar-header h5 {
            font-weight: 600;
            letter-spacing: 1px;
            color: #fff;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 16px 25px;
            color: #94a3b8;
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
            font-weight: 500;
        }

        .nav-link i {
            width: 30px;
            font-size: 1.2em;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(52, 152, 219, 0.15) 0%, transparent 100%);
            border-left: 4px solid var(--primary-color);
        }

        .main-wrapper {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: rgba(15, 23, 42, 0.85);
            padding: 18px 30px;
            border-radius: 15px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--button-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            font-weight: bold;
        }

        /* =========================================
           Premium Dashboard Cards
           ========================================= */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98));
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            /* แสงสะท้อนขอบบน */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* แสงสะท้อนจางๆ ในกล่อง */
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.05), transparent 60%);
            pointer-events: none;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            z-index: 1;
        }

        .stat-label {
            color: #cbd5e1;
            font-size: 0.85rem;
            font-family: 'Sarabun';
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .stat-val {
            font-size: 2.8rem;
            font-weight: 700;
            font-family: 'Poppins';
            color: #ffffff;
            line-height: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .stat-icon-wrapper {
            width: 65px;
            height: 65px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            z-index: 1;
        }

        /* Chart Section */
        .charts-container {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
        }

        .chart-card {
            background: rgba(15, 23, 42, 0.9);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .chart-title {
            font-family: 'Sarabun';
            font-weight: 500;
            font-size: 1.1rem;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .charts-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <nav class="sidebar">
        <div class="sidebar-header">
            <img src="img/pt2.png" alt="Logo">
            <h5>Aneurysm Registry</h5>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="./dashboard.php" class="nav-link active">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="./register.php" class="nav-link">
                    <i class="fa-solid fa-user-plus"></i> <span>ลงทะเบียนผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="./search.php" class="nav-link">
                    <i class="fa-solid fa-magnifying-glass"></i> <span>ค้นหาข้อมูลผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="./info/info.php" class="nav-link">
                    <i class="fa-solid fa-circle-info"></i> <span>ข้อมูลทั่วไป</span>
                </a>
            </li>
        </ul>

    </nav>

    <div class="main-wrapper">
        <header class="top-bar">
            <div class="user-profile">
                <div class="user-avatar">พ</div>
                <div>
                    <div style="font-size: 0.85rem; color: #cbd5e1;">ยินดีต้อนรับกลับ</div>
                    <div style="font-weight: 600; color: #fff;">พยาบาลวิชาชีพ</div>
                </div>
            </div>
            <div style="color: #cbd5e1; font-weight: 500; font-family: 'Poppins';">
                <i class="fa-regular fa-calendar me-2" style="color: var(--primary-color);"></i> <?php echo date('d M Y'); ?>
            </div>
        </header>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Total Patients</span>
                    <span class="stat-val"><?= number_format($total) ?></span>
                </div>
                <div class="stat-icon-wrapper" style="background: rgba(52, 152, 219, 0.15); color: #3498db;">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Clipping Done</span>
                    <span class="stat-val" style="color: var(--color-success);"><?= number_format($count_clipping) ?></span>
                </div>
                <div class="stat-icon-wrapper" style="background: rgba(46, 204, 113, 0.15); color: var(--color-success);">
                    <i class="fa-solid fa-scissors"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Coiling Done</span>
                    <span class="stat-val" style="color: var(--color-warning);"><?= number_format($count_coiling) ?></span>
                </div>
                <div class="stat-icon-wrapper" style="background: rgba(241, 196, 15, 0.15); color: var(--color-warning);">
                    <i class="fa-solid fa-dharmachakra"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Hypertension</span>
                    <span class="stat-val" style="color: var(--color-danger);"><?= number_format($count_ht) ?></span>
                </div>
                <div class="stat-icon-wrapper" style="background: rgba(231, 76, 60, 0.15); color: var(--color-danger);">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-card">
                <div class="chart-header">
                    <span class="chart-title"><i class="fa-solid fa-chart-pie me-2 text-primary"></i> สัดส่วนการรักษา</span>
                </div>
                <div style="position: relative; height: 280px; width: 100%; display: flex; justify-content: center;">
                    <canvas id="txChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-header">
                    <span class="chart-title"><i class="fa-solid fa-smoking me-2 text-danger"></i> ปัจจัยเสี่ยง (ประวัติสูบบุหรี่)</span>
                </div>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="smokeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#cbd5e1';
        Chart.defaults.font.family = 'Sarabun';
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(15, 23, 42, 0.9)';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;

        // Doughnut Chart (สัดส่วนการรักษา)
        new Chart(document.getElementById('txChart'), {
            type: 'doughnut',
            data: {
                labels: ['Clipping', 'Coiling'],
                datasets: [{
                    data: [<?= $count_clipping ?>, <?= $count_coiling ?>],
                    backgroundColor: ['#2ecc71', '#f1c40f'],
                    borderColor: '#0f172a',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });

        // Bar Chart (ประวัติสูบบุหรี่)
        new Chart(document.getElementById('smokeChart'), {
            type: 'bar',
            data: {
                labels: ['สูบบุหรี่', 'ไม่สูบบุหรี่'],
                datasets: [{
                    label: 'จำนวนผู้ป่วย (ราย)',
                    data: [<?= $sub_smoke ?>, <?= $total - $sub_smoke ?>],
                    backgroundColor: ['#e74c3c', 'rgba(52, 152, 219, 0.5)'],
                    borderRadius: 12,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255,255,255,0.05)',
                            drawBorder: false
                        },
                        border: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>

</html>