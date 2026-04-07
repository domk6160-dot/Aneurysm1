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

// รับค่า hn จาก URL ที่ส่งมาจากหน้าค้นหา
$hn = isset($_GET['hn']) ? $_GET['hn'] : '';
$patient = [];

// ดึงข้อมูลผู้ป่วยมาแสดง
if (!empty($hn)) {
    $sql = "SELECT * FROM patients WHERE hn = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $hn);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    }
}

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anesthesia System - ข้อมูลทั่วไป</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        /* ===== สไตล์ช่องกรอกข้อมูล Premium Glassmorphism ===== */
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

        .form-control-custom:focus {
            outline: none;
            border-color: #3498db !important;
            background-color: rgba(52, 152, 219, 0.05) !important;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.4) !important;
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

        /* ทำให้ช่อง Readonly ดูทึบขึ้น เพื่อให้รู้ว่าแก้ไขไม่ได้ */
        .form-control-custom[readonly],
        select.form-control-custom:disabled {
            background-color: rgba(255, 255, 255, 0.02) !important;
            color: rgba(255, 255, 255, 0.5) !important;
            cursor: not-allowed;
            border: 1px dashed rgba(255, 255, 255, 0.2) !important;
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
                <a href="../dashboard.php" class="nav-link">
                    <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../register.php" class="nav-link">
                    <i class="fa-solid fa-user-plus"></i> <span>ลงทะเบียนผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../search.php" class="nav-link">
                    <i class="fa-solid fa-magnifying-glass"></i> <span>ค้นหาข้อมูลผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="info.php" class="nav-link active">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>ข้อมูลทั่วไป</span>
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

        <form id="infoForm" action="ques.php" method="GET">
            <input type="hidden" name="hn" value="<?= htmlspecialchars($hn) ?>">

            <section class="content-card">
    <div class="info-container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-id-card me-2 text-primary"></i> ข้อมูลทั่วไปผู้ป่วย</h2>
                <small class="text-muted" style="font-family: 'Sarabun';">พิมพ์ HN เพื่อค้นหา ข้อมูลจะแสดงอัตโนมัติ (ไม่สามารถแก้ไขข้อมูลอื่นได้)</small>
            </div>
        </div>

        <hr class="divider">

        <div class="info-grid">
            <div class="info-section-title" style="margin-bottom: 15px;">
                <i class="fa-solid fa-user-tag me-2"></i> ข้อมูลระบุตัวตน (Identification)
            </div>

            <div class="grid-row">
                <div class="info-item">
                    <label class="poppins-text">Hospital Number (HN)</label>
                    <input type="text" id="hn" name="hn" class="form-control-custom poppins-text" placeholder="พิมพ์ HN และคลิกพื้นที่ว่าง...">
                </div>
                <div class="info-item">
                    <label class="poppins-text">Admission Number (AN)</label>
                    <input type="text" id="an" name="an" class="form-control-custom poppins-text" readonly placeholder="-">
                </div>
            </div>
            <div class="grid-row">
                <div class="info-item">
                    <label>คำนำหน้า</label>
                    <select id="title" class="form-control-custom" disabled>
                        <option value="">-- เลือก --</option>
                        <option value="ด.ช.">ด.ช.</option>
                        <option value="ด.ญ.">ด.ญ.</option>
                        <option value="นาย">นาย</option>
                        <option value="นาง">นาง</option>
                        <option value="นางสาว">นางสาว</option>
                    </select>
                </div>
                <div class="info-item">
                    <label>ชื่อ</label>
                    <input type="text" id="f_name" class="form-control-custom" readonly placeholder="-">
                </div>
                <div class="info-item">
                    <label>นามสกุล</label>
                    <input type="text" id="l_name" class="form-control-custom" readonly placeholder="-">
                </div>
            </div>

            <div class="grid-row">
                <div class="info-item">
                    <label>วันที่มาถึง รพ.</label>
                    <input type="date" id="admit_date" class="form-control-custom poppins-text" readonly>
                </div>
                <div class="info-item">
                    <label>วันที่จำหน่าย</label>
                    <input type="date" id="discharge_date" class="form-control-custom poppins-text" readonly>
                </div>
                <div class="info-item">
                    <label>อายุ (ปี)</label>
                    <input type="number" id="age" class="form-control-custom poppins-text" readonly placeholder="-">
                </div>
            </div>

            <div class="grid-row">
                <div class="info-item">
                    <label>เพศ</label>
                    <select id="gender" class="form-control-custom" disabled>
                        <option value="">-- เลือก --</option>
                        <option value="male">ชาย</option>
                        <option value="female">หญิง</option>
                        <option value="other">อื่นๆ</option>
                    </select>
                </div>
                <div class="info-item">
                    <label>สิทธิการรักษา</label>
                    <select id="privilege" class="form-control-custom" disabled>
                        <option value="">-- เลือก --</option>
                        <option value="social_in">ประกันสังคมในเครือ</option>
                        <option value="social_out">ประกันสังคมนอกเครือ</option>
                        <option value="30baht_in">บัตรทองในเขต</option>
                        <option value="30baht_out">บัตรทองนอกเขต</option>
                        <option value="self">จ่ายเงินเอง</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</section>

            <div class="section-divider"><span>ข้อมูลการมาโรงพยาบาล</span></div>

            <section class="content-card">
                <div class="info-container">

                    <div class="info-section-title" style="margin-bottom: 15px;">
                        <i class="fa-solid fa-truck-medical me-2"></i> ข้อมูลการมาโรงพยาบาล (ระบุเพิ่มเติม)
                    </div>

                    <div class="grid-row">
                        <div class="info-item">
                            <label>วิธีมาโรงพยาบาล</label>
                            <select name="transportation" id="transportation" class="form-control-custom" required>
                                <option value="">-- เลือก --</option>
                                <option value="self">มาเอง</option>
                                <option value="ems">EMS</option>
                                <option value="refer">Refer</option>
                            </select>
                        </div>

                        <div class="info-item" id="province_box" style="display:none;">
                            <label>จังหวัด (Refer)</label>
                            <select name="province" id="province" class="form-control-custom">
                                <option value="">-- เลือกจังหวัด --</option>
                                <option value="ตรัง">ตรัง</option>
                                <option value="พัทลุง">พัทลุง</option>
                                <option value="สตูล">สตูล</option>
                                <option value="สงขลา">สงขลา</option>
                                <option value="ปัตตานี">ปัตตานี</option>
                                <option value="ยะลา">ยะลา</option>
                                <option value="นราธิวาส">นราธิวาส</option>
                            </select>
                        </div>

                        <div class="info-item" id="hospital_box" style="display:none;">
                            <label>โรงพยาบาลต้นทาง</label>
                            <select name="hospital" id="hospital" class="form-control-custom">
                                <option value="">-- เลือกโรงพยาบาล --</option>
                            </select>
                        </div>
                    </div>

                    <hr class="divider">

                    <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                        <button type="submit" class="btn-primary" style="background-color: #198754; padding: 12px 25px;">
                            ไปหน้าแบบสอบถาม <i class="fa-solid fa-chevron-right ms-2"></i>
                        </button>
                    </div>

                </div>
            </section>
        </form>

    </div>

    <script>
        const hospitals = {
            "ตรัง": ["โรงพยาบาลตรัง", "โรงพยาบาลย่านตาขาว", "โรงพยาบาลกันตัง", "โรงพยาบาลห้วยยอด", "โรงพยาบาลนาโยง", "โรงพยาบาลรัษฎา"],
            "พัทลุง": ["โรงพยาบาลพัทลุง", "รพ.ควนขนุน", "โรงพยาบาลควนขนุน", "โรงพยาบาลป่าพะยอม", "โรงพยาบาลศรีนครินทร์ (พัทลุง)", "โรงพยาบาลบางแก้ว", "โรงพยาบาลศรีบรรพต"],
            "สตูล": ["โรงพยาบาลสตูล", "โรงพยาบาลละงู", "โรงพยาบาลทุ่งหว้า", "โรงพยาบาลควนโดน", "โรงพยาบาลควนกาหลง", "โรงพยาบาลมะนัง"],
            "สงขลา": ["โรงพยาบาลสงขลา", "โรงพยาบาลหาดใหญ่", "โรงพยาบาลสะเดา", "โรงพยาบาลจะนะ", "โรงพยาบาลเทพา", "โรงพยาบาลนาทวี",
                "โรงพยาบาลรัตภูมิ", "โรงพยาบาลสิงหนคร", "โรงพยาบาลสิงหนคร", "โรงพยาบาลสะบ้าย้อย",
                "โรงพยาบาลสทิงพระ", "โรงพยาบาลนาหม่อม", "โรงพยาบาลบางกล่ำ"
            ],
            "ปัตตานี": ["โรงพยาบาลปัตตานี", "โรงพยาบาลยะรัง", "โรงพยาบาลโคกโพธิ์", "โรงพยาบาลสายบุรี", "โรงพยาบาลหนองจิก", "โรงพยาบาลมายอ"],
            "ยะลา": ["โรงพยาบาลยะลา", "โรงพยาบาลเบตง", "โรงพยาบาลรามัน", "โรงพยาบาลกาบัง", "โรงพยาบาลธารโต", "โรงพยาบาลกรงปินัง"],
            "นราธิวาส": ["โรงพยาบาลนราธิวาสราชนครินทร์", "โรงพยาบาลสุไหงโก-ลก", "โรงพยาบาลตากใบ", "โรงพยาบาลรือเสาะ", "โรงพยาบาลศรีสาคร", "โรงพยาบาลบาเจาะ", "โรงพยาบาลแว้ง"]
        };

        const transport = document.getElementById("transportation");
        const provinceBox = document.getElementById("province_box");
        const hospitalBox = document.getElementById("hospital_box");
        const province = document.getElementById("province");
        const hospital = document.getElementById("hospital");

        transport.addEventListener("change", function() {
            if (this.value === "refer") {
                provinceBox.style.display = "block";
                hospitalBox.style.display = "block";
                province.required = true;
                hospital.required = true;
            } else {
                provinceBox.style.display = "none";
                hospitalBox.style.display = "none";
                province.required = false;
                hospital.required = false;
                province.value = "";
                hospital.innerHTML = '<option value="">-- เลือกโรงพยาบาล --</option>';
            }
        });

        province.addEventListener("change", function() {
            const selected = this.value;
            hospital.innerHTML = '<option value="">-- เลือกโรงพยาบาล --</option>';

            if (hospitals[selected]) {
                hospitals[selected].forEach(h => {
                    const opt = document.createElement("option");
                    opt.value = h;
                    opt.textContent = h;
                    hospital.appendChild(opt);
                });
            }
        });
    </script>
</body>
</html>
<script>
    document.getElementById('hn').addEventListener('blur', function() {
        let hnValue = this.value.trim();
        
        if (hnValue !== '') {
            // เรียกใช้งานไฟล์ PHP เพื่อดึงข้อมูลมาแสดงแบบเรียลไทม์
            fetch('get_patient_data.php?hn=' + hnValue)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // ถ้าเจอข้อมูล ให้จับยัดลงช่องต่างๆ
                        document.getElementById('an').value = data.patient.an || '-';
                        document.getElementById('title').value = data.patient.title || '';
                        document.getElementById('f_name').value = data.patient.f_name || '';
                        document.getElementById('l_name').value = data.patient.l_name || '';
                        document.getElementById('admit_date').value = data.patient.admit_date || '';
                        document.getElementById('discharge_date').value = data.patient.discharge_date || '';
                        document.getElementById('age').value = data.patient.age || '';
                        document.getElementById('gender').value = data.patient.gender || '';
                        document.getElementById('privilege').value = data.patient.privilege || '';
                    } else {
                        // ถ้าไม่เจอข้อมูล ให้ล้างค่าทิ้ง และแจ้งเตือน
                        alert('ไม่พบข้อมูลผู้ป่วยรหัส HN: ' + hnValue);
                        document.getElementById('an').value = '';
                        document.getElementById('title').value = '';
                        document.getElementById('f_name').value = '';
                        document.getElementById('l_name').value = '';
                        document.getElementById('admit_date').value = '';
                        document.getElementById('discharge_date').value = '';
                        document.getElementById('age').value = '';
                        document.getElementById('gender').value = '';
                        document.getElementById('privilege').value = '';
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });
</script>
