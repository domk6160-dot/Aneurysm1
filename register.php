<?php
session_start();

// เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "aneurysm registry";

$errors = array();

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่าให้ใช้ภาษาไทย (UTF-8) ได้อย่างถูกต้อง
$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ดึงข้อมูลจากฟอร์มให้ตรงกับฟิลด์
    $hn = isset($_POST['hn']) ? trim($_POST['hn']) : '';
    $an = isset($_POST['an']) ? trim($_POST['an']) : '';
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $f_name = isset($_POST['f_name']) ? trim($_POST['f_name']) : '';
    $l_name = isset($_POST['l_name']) ? trim($_POST['l_name']) : '';
    
    // แปลงวันที่ ถ้าไม่ได้กรอกให้เป็น NULL
    $admit_date = !empty($_POST['admit_date']) ? $_POST['admit_date'] : NULL;
    $discharge_date = !empty($_POST['discharge_date']) ? $_POST['discharge_date'] : NULL;
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : NULL;
    
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $privilege = isset($_POST['privilege']) ? trim($_POST['privilege']) : '';

    // ตรวจสอบว่าข้อมูลสำคัญถูกกรอกหรือไม่
    if (empty($hn) || empty($f_name) || empty($l_name)) {
        $errors[] = "กรุณากรอกข้อมูลที่จำเป็น (*) ให้ครบถ้วน (HN, ชื่อ, นามสกุล)";
    }

    // ตรวจสอบว่ารหัส HN นี้มีอยู่ในฐานข้อมูลหรือยัง
    if(empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM patients WHERE hn = ?");
        $stmt->bind_param("s", $hn);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "รหัส HN : ".$hn." นี้ถูกลงทะเบียนไว้แล้ว กรุณาตรวจสอบอีกครั้ง";
        }
        $stmt->close();
    }

    // หากไม่มีข้อผิดพลาด ให้บันทึกลงฐานข้อมูล
    if (empty($errors)) {
        // สร้าง SQL สำหรับการบันทึกข้อมูล
        $stmt = $conn->prepare("INSERT INTO patients (hn, an, title, f_name, l_name, admit_date, discharge_date, age, gender, privilege) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // s = string, i = integer (d = double ถ้ามีทศนิยม)
        $stmt->bind_param("sssssssdss", $hn, $an, $title, $f_name, $l_name, $admit_date, $discharge_date, $age, $gender, $privilege);

        // ตรวจสอบผลการดำเนินการ
        if ($stmt->execute()) {
            // สมัครสมาชิกสำเร็จ
            echo "<script>alert('ลงทะเบียนผู้ป่วยเรียบร้อยแล้ว'); window.location.href='search.php';</script>";
            exit();
        } else {
            $errors[] = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนผู้ป่วย</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">

    <style>
        /* ===== ไฟล์ register.css (ฉบับปรับปรุงธีม Glassmorphism พรีเมียม) ===== */
        :root {
            --primary-color: #3498db;
            --primary-glow: rgba(52, 152, 219, 0.4);
            --background-color: #2c3e50;
            --button-color: linear-gradient(135deg, #3498db, #2980b9);
            --button-hover: linear-gradient(135deg, #2980b9, #1f618d);
            --font-th: 'Sarabun', sans-serif;
            --font-en: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-th);
            background-image: url('img/pt1.jpg'); /* ใส่ภาพพื้นหลังที่ต้องการ */
            background-color: #121212; /* เผื่อภาพไม่โหลด */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            display: flex;
            min-height: 100vh;
        }

        /* --- ดีไซน์กล่องฟอร์ม Glassmorphism ให้ดูแพงและสะอาดตา --- */
        .container {
            width: 90%;
            max-width: 850px;
            /* ปรับให้จัดกึ่งกลางในพื้นที่ที่เหลือจาก Sidebar */
            margin: 50px auto; 
            background: rgba(20, 30, 48, 0.75); /* โทนสีกรมท่าโปร่งใส */
            padding: 45px 50px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        h1 {
            font-family: var(--font-en);
            font-size: 2.4em;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #fff, #a2cfff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.05em;
        }

        .form-grid {
            display: grid;
            gap: 20px 30px;
        }

        .grid-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px 30px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        label {
            display: block;
            font-size: 0.95em;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }
        
        .text-danger {
            color: #ff6b6b;
        }

        /* ===== ดีไซน์ช่องกรอกข้อมูลแบบพรีเมียม ===== */
        .form-input {
            width: 100%;
            padding: 14px 18px;
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            color: #ffffff;
            font-family: var(--font-th);
            font-size: 1em;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-input:hover:not([readonly]) {
            background-color: rgba(255, 255, 255, 0.09);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.05);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-input[readonly] {
            background-color: rgba(255, 255, 255, 0.02);
            color: rgba(255, 255, 255, 0.5);
            cursor: not-allowed;
        }

        /* แก้ไขหน้าตา Select ให้สวยงาม */
        select.form-input {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1.2rem center;
            background-size: 1em;
            cursor: pointer;
        }

        select.form-input option {
            background: #2c3e50;
            color: #ffffff;
        }

        /* ปรับไอคอนปฏิทินในช่อง date ให้เป็นสีขาว */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        /* --- ดีไซน์ปุ่ม --- */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: var(--button-color);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: var(--font-th);
            font-size: 1.15em;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .submit-btn:hover {
            background: var(--button-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.4);
        }

        .submit-btn:active {
            transform: translateY(1px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95em;
        }

        .login-link a {
            color: #6eb5ff;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* กล่องแสดง Error แบบ Glassmorphism */
        .error-box {
            background-color: rgba(231, 76, 60, 0.15);
            backdrop-filter: blur(5px);
            color: #ff6b6b;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            border-left: 5px solid #e74c3c;
            border-right: 1px solid rgba(231, 76, 60, 0.3);
            border-top: 1px solid rgba(231, 76, 60, 0.3);
            border-bottom: 1px solid rgba(231, 76, 60, 0.3);
        }

        .error-box p {
            margin: 5px 0;
            padding: 0;
            font-size: 0.95em;
            text-align: left;
        }

        @media (max-width: 768px) {
            .grid-row {
                grid-template-columns: 1fr;
                gap: 18px;
            }
            .container {
                padding: 30px 25px;
                margin: 20px auto;
            }
            h1 { font-size: 2em; }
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
                <a href="register.php" class="nav-link active">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>ลงทะเบียนผู้ป่วย</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="./search.php" class="nav-link">
                    <i class="fa-solid fa-magnifying-glass"></i> <span>ค้นหาข้อมูลผู้ป่วย</span>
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

    <div class="container">
        <main>
            <div class="header">
                <h1>ลงทะเบียนผู้ป่วย</h1>
                <p>กรุณากรอกข้อมูลเพื่อทำการลงทะเบียนผู้ป่วย</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-grid">
                    
                    <div class="grid-row">
                        <div class="info-item">
                            <label style="font-family: var(--font-en);">Hospital Number (HN) <span class="text-danger">*</span></label>
                            <input type="text" name="hn" class="form-input" placeholder="เช่น 67-000123" value="<?php echo isset($_POST['hn']) ? htmlspecialchars($_POST['hn']) : ''; ?>" required>
                        </div>
                        <div class="info-item">
                            <label style="font-family: var(--font-en);">Admission Number (AN)</label>
                            <input type="text" name="an" class="form-input" placeholder="เช่น 67-9999" value="<?php echo isset($_POST['an']) ? htmlspecialchars($_POST['an']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="grid-row">
                        <div class="info-item">
                            <label>คำนำหน้า</label>
                            <select name="title" class="form-input">
                                <option value="">-- เลือก --</option>
                                <option value="ด.ช." <?php if(isset($_POST['title']) && $_POST['title']=='ด.ช.') echo 'selected'; ?>>ด.ช.</option>
                                <option value="ด.ญ." <?php if(isset($_POST['title']) && $_POST['title']=='ด.ญ.') echo 'selected'; ?>>ด.ญ.</option>
                                <option value="นาย" <?php if(isset($_POST['title']) && $_POST['title']=='นาย') echo 'selected'; ?>>นาย</option>
                                <option value="นาง" <?php if(isset($_POST['title']) && $_POST['title']=='นาง') echo 'selected'; ?>>นาง</option>
                                <option value="นางสาว" <?php if(isset($_POST['title']) && $_POST['title']=='นางสาว') echo 'selected'; ?>>นางสาว</option>
                            </select>
                        </div>
                        <div class="info-item">
                            <label>ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" name="f_name" class="form-input" placeholder="ชื่อ" value="<?php echo isset($_POST['f_name']) ? htmlspecialchars($_POST['f_name']) : ''; ?>" required>
                        </div>
                        <div class="info-item">
                            <label>นามสกุล <span class="text-danger">*</span></label>
                            <input type="text" name="l_name" class="form-input" placeholder="นามสกุล" value="<?php echo isset($_POST['l_name']) ? htmlspecialchars($_POST['l_name']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="grid-row">
                        <div class="info-item">
                            <label>วันที่มาถึง รพ.</label>
                            <input type="date" name="admit_date" class="form-input" value="<?php echo isset($_POST['admit_date']) ? $_POST['admit_date'] : ''; ?>">
                        </div>
                        <div class="info-item">
                            <label>วันที่จำหน่าย</label>
                            <input type="date" name="discharge_date" class="form-input" value="<?php echo isset($_POST['discharge_date']) ? $_POST['discharge_date'] : ''; ?>">
                        </div>
                        <div class="info-item">
                            <label>อายุ (ปี)</label>
                            <input type="number" id="age_display" name="age" class="form-input" placeholder="ระบุอายุ" value="<?php echo isset($_POST['age']) ? $_POST['age'] : ''; ?>">
                        </div>
                    </div>

                    <div class="grid-row">
                        <div class="info-item">
                            <label>เพศ</label>
                            <select name="gender" class="form-input">
                                <option value="">-- เลือก --</option>
                                <option value="male" <?php if(isset($_POST['gender']) && $_POST['gender']=='male') echo 'selected'; ?>>ชาย</option>
                                <option value="female" <?php if(isset($_POST['gender']) && $_POST['gender']=='female') echo 'selected'; ?>>หญิง</option>
                                <option value="other" <?php if(isset($_POST['gender']) && $_POST['gender']=='other') echo 'selected'; ?>>อื่นๆ</option>
                            </select>
                        </div>
                        <div class="info-item">
                            <label>สิทธิการรักษา</label>
                            <select name="privilege" class="form-input">
                                <option value="">-- เลือก --</option>
                                <option value="social_in" <?php if(isset($_POST['privilege']) && $_POST['privilege']=='social_in') echo 'selected'; ?>>ประกันสังคมในเครือ</option>
                                <option value="social_out" <?php if(isset($_POST['privilege']) && $_POST['privilege']=='social_out') echo 'selected'; ?>>ประกันสังคมนอกเครือ</option>
                                <option value="30baht_in" <?php if(isset($_POST['privilege']) && $_POST['privilege']=='30baht_in') echo 'selected'; ?>>บัตรทองในเขต</option>
                                <option value="30baht_out" <?php if(isset($_POST['privilege']) && $_POST['privilege']=='30baht_out') echo 'selected'; ?>>บัตรทองนอกเขต</option>
                                <option value="self" <?php if(isset($_POST['privilege']) && $_POST['privilege']=='self') echo 'selected'; ?>>จ่ายเงินเอง</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn"> บันทึกข้อมูลผู้ป่วย</button>
            </form>

            <p class="login-link">มีทะเบียนผู้ป่วยอยู่แล้ว? <a href="search.php">ค้นหาประวัติที่นี่</a></p>
        </main>
    </div>

</body>

</html>