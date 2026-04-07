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

// รับค่าจากฟอร์มค้นหา
$search_name = isset($_GET['name']) ? trim($_GET['name']) : '';
$date_start = isset($_GET['date_start']) ? trim($_GET['date_start']) : '';
$date_end = isset($_GET['date_end']) ? trim($_GET['date_end']) : '';

// สร้างคำสั่ง SQL พื้นฐาน
$sql = "SELECT * FROM patients WHERE 1=1";
$params = [];
$types = "";

// กรณีมีการค้นหาด้วยคำค้น (ค้นหาได้ทั้ง HN, AN, ชื่อ, นามสกุล, วันที่มาถึง, วันที่จำหน่าย)
if (!empty($search_name)) {
    $sql .= " AND (hn LIKE ? OR an LIKE ? OR f_name LIKE ? OR l_name LIKE ? OR admit_date LIKE ? OR discharge_date LIKE ?)";
    $search_term = "%{$search_name}%";
    
    // ใส่ Parameter 6 ตัวตามจำนวนเงื่อนไขด้านบน
    for ($j = 0; $j < 6; $j++) {
        $params[] = $search_term;
        $types .= "s";
    }
}

// กรณีมีการค้นหาด้วยช่วงวันที่ (ครอบคลุมทั้ง วันที่มาถึง และ วันที่จำหน่าย)
if (!empty($date_start) && !empty($date_end)) {
    $sql .= " AND ((admit_date >= ? AND admit_date <= ?) OR (discharge_date >= ? AND discharge_date <= ?))";
    array_push($params, $date_start, $date_end, $date_start, $date_end);
    $types .= "ssss";
} elseif (!empty($date_start)) {
    $sql .= " AND (admit_date >= ? OR discharge_date >= ?)";
    array_push($params, $date_start, $date_start);
    $types .= "ss";
} elseif (!empty($date_end)) {
    $sql .= " AND (admit_date <= ? OR discharge_date <= ?)";
    array_push($params, $date_end, $date_end);
    $types .= "ss";
}

// เรียงลำดับจากข้อมูลใหม่สุดไปเก่าสุด
$sql .= " ORDER BY created_at DESC";

// เตรียมและรันคำสั่ง SQL อย่างปลอดภัย
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// อาร์เรย์สำหรับแปลงค่าสิทธิการรักษา
$privilege_map = [
    'social_in' => 'ประกันสังคมในเครือ',
    'social_out' => 'ประกันสังคมนอกเครือ',
    '30baht_in' => 'บัตรทองในเขต',
    '30baht_out' => 'บัตรทองนอกเขต',
    'self' => 'จ่ายเงินเอง'
];
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anesthesia System - ค้นหาผู้ป่วย</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        /* ===== สไตล์ช่องกรอกข้อมูล Premium Glassmorphism (นำมาจากหน้า Register) ===== */
        .form-control-custom {
            width: 100%;
            padding: 14px 18px !important;
            background-color: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 10px !important;
            color: #ffffff !important;
            font-family: 'Sarabun', sans-serif;
            font-size: 1em;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control-custom:hover:not([readonly]) {
            background-color: rgba(255, 255, 255, 0.09) !important;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #3498db !important;
            background-color: rgba(52, 152, 219, 0.05) !important;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.4) !important;
        }

        .form-control-custom::placeholder {
            color: rgba(255, 255, 255, 0.4) !important;
        }

        select.form-control-custom {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 1.2rem center !important;
            background-size: 1em !important;
            cursor: pointer;
        }

        select.form-control-custom option {
            background: #2c3e50;
            color: #ffffff;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        .form-control-custom[readonly] {
            background-color: rgba(255, 255, 255, 0.02) !important;
            color: rgba(255, 255, 255, 0.6) !important;
            cursor: not-allowed;
        }

        /* =========================================
           สไตล์สำหรับตาราง (Table)
           ========================================= */
        .table-responsive {
            overflow-x: auto;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-custom th,
        .table-custom td {
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            text-align: left;
            font-size: 0.95rem;
        }

        .table-custom th {
            background-color: #495057;
            color: #ffffff;
            font-weight: 600;
            white-space: nowrap;
        }

        .table-custom tbody tr:hover {
            background-color: #8e9296;
        }

        .text-center {
            text-align: center;
        }

        .empty-row {
            text-align: center;
            color: #ffcccc;
            padding: 30px !important;
            font-size: 1.1em;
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
                <a href="./dashboard.php" class="nav-link">
                    <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="./register.php" class="nav-link">
                    <i class="fa-solid fa-user-plus"></i> <span>ลงทะเบียนผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="search.php" class="nav-link active">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>ค้นหาข้อมูลผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../hospital/info/info.php" class="nav-link">
                    <i class="fa-solid fa-circle-info"></i> <span>ข้อมูลทั่วไป</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="logout.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> <span>ออกจากระบบ</span>
            </a>
        </div>
    </nav>

    <div class="main-wrapper">
        <header class="top-bar">
            <div>
                <span>ยินดีต้อนรับ: <strong>พยาบาล</strong></span>
                <span class="badge bg-primary ms-2" style="font-size: 0.7em;">ขั้นสูง</span>
            </div>
            <div>
                <i class="fa-regular fa-calendar-days me-2"></i>
                <?php echo date('d/m/') . (date('Y') + 543); ?>
            </div>
        </header>

        <section class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-search me-2 text-primary"></i> ค้นหาประวัติผู้ป่วย</h2>
                    <small class="text-muted" style="font-family: 'Sarabun';">ค้นหาจากรหัส HN, AN, ชื่อ, นามสกุล หรือวันที่</small>
                </div>
            </div>
            <hr class="divider">

            <form action="search.php" method="GET">
                <div class="grid-row">
                    <div class="info-item">
                        <label>คำค้นหา (HN, AN, ชื่อ, นามสกุล, วันที่)</label>
                        <input type="text" id="name" name="name" class="form-control-custom poppins-text" placeholder="พิมพ์คำค้นหา..." value="<?php echo htmlspecialchars($search_name); ?>">
                    </div>
                    <div class="info-item">
                        <label>ช่วงวันที่ (ตั้งแต่)</label>
                        <input type="date" name="date_start" class="form-control-custom poppins-text" value="<?php echo htmlspecialchars($date_start); ?>">
                    </div>
                    <div class="info-item">
                        <label>วันที่จำหน่าย</label>
                        <input type="date" name="date_end" class="form-control-custom poppins-text" value="<?php echo htmlspecialchars($date_end); ?>">
                    </div>
                </div>

                <div class="action-buttons mt-3">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-magnifying-glass me-2"></i> ค้นหาข้อมูล
                    </button>
                    <a href="search.php" class="btn-secondary">
                        <i class="fa-solid fa-rotate-left me-2"></i> ล้างค่า
                    </a>
                </div>
            </form>
        </section>
        <br>

        <section class="content-card">
            <h3 style="margin-top:0; color: #ffffff; font-family: 'Sarabun', sans-serif;">ผลการค้นหา</h3>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ลำดับ</th>
                            <th>HN</th>
                            <th>AN</th>
                            <th>ชื่อ - นามสกุล</th>
                            <th>วันที่มารักษา</th>
                            <th>สิทธิการรักษา</th>
                            <th class="text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result->num_rows > 0) {
                            $i = 1;
                            while ($row = $result->fetch_assoc()) {
                                // ประกอบชื่อเต็ม
                                $full_name = $row['title'] . $row['f_name'] . ' ' . $row['l_name'];
                                
                                // จัดการรูปแบบวันที่เป็นแบบไทย (พ.ศ.)
                                $admit_date_th = '-';
                                if (!empty($row['admit_date'])) {
                                    $time = strtotime($row['admit_date']);
                                    $admit_date_th = date('d/m/', $time) . (date('Y', $time) + 543);
                                }

                                // แปลงสิทธิการรักษา
                                $privilege_key = $row['privilege'];
                                $privilege_th = isset($privilege_map[$privilege_key]) ? $privilege_map[$privilege_key] : '-';
                                
                                echo "<tr>";
                                echo "<td>" . $i++ . "</td>";
                                echo "<td class='poppins-text'>" . htmlspecialchars($row['hn']) . "</td>";
                                echo "<td class='poppins-text'>" . (!empty($row['an']) ? htmlspecialchars($row['an']) : '-') . "</td>";
                                echo "<td>" . htmlspecialchars($full_name) . "</td>";
                                echo "<td class='poppins-text'>" . $admit_date_th . "</td>";
                                echo "<td>" . $privilege_th . "</td>";
                                echo "<td class='text-center'>
                                        <a href='../hospital/info/info.php?hn=" . urlencode($row['hn']) . "' class='btn-info'>
                                            <i class='fa-solid fa-eye'></i> ดูข้อมูล
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            // แสดงเมื่อค้นหาไม่พบข้อมูล
                            echo "<tr><td colspan='7' class='empty-row'><i class='fa-solid fa-folder-open me-2'></i> ไม่พบข้อมูลผู้ป่วยที่ค้นหา</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</body>

</html>