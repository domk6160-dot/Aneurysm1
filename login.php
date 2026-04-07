<?php
session_start();

// --- การตั้งค่าการเชื่อมต่อฐานข้อมูล ---
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "kpi";

// --- ตัวแปรสำหรับเก็บข้อมูลฟอร์มและข้อผิดพลาด ---
$error = null;
$username_input = ""; // เก็บค่า username ที่ผู้ใช้กรอก

// --- ประมวลผลฟอร์มเมื่อมีการส่งข้อมูลมา ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // เชื่อมต่อฐานข้อมูล
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    if ($conn->connect_error) {
        // ใช้ตัวแปร $error แทน $_SESSION เพื่อแสดงผลทันที
        $error = "Database Connection Failed: " . $conn->connect_error;
    } else {
        // ตั้งค่า character set เป็น utf8
        $conn->set_charset("utf8");

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $username_input = $username; // เก็บค่า username ไว้

        if (empty($username) || empty($password)) {
            $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
        } else {
            $stmt = $conn->prepare("SELECT id, username, password, position FROM users WHERE username = ? OR email = ?");
            if (!$stmt) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param("ss", $username, $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();

                    // ตรวจสอบรหัสผ่าน
                    if (password_verify($password, $user['password'])) {
                        // ตั้งค่า session
                        $_SESSION['id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['position'] = $user['position'];

                        // เปลี่ยนเส้นทางตามตำแหน่ง (position)
                        if ($user['position'] == 'ผู้บริหาร') {
                            header("Location: index.php");
                        } else if ($user['position'] == 'อาจารย์') {
                            header("Location: professor.php");
                        } else {
                            // สำหรับตำแหน่งอื่นๆ เช่น 'บุคลากร'
                            header("Location: index.php");
                        }
                        exit();
                    } else {
                        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
                    }
                } else {
                    $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
                }
                $stmt->close();
            }
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary-color: #3498db;
            --background-color: #2c3e50;
            --button-color: #2980b9;
            --button-hover: #2471a3;
            --font-family: 'Poppins', sans-serif;
            --error-color: #e74c3c;
            --success-color: #2ecc71;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-image: url('img/pt1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 420px;
            background: rgba(44, 62, 80, 0.85);
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(52, 152, 219, 0.3);
            text-align: center;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            width: 200px;
            height: 200px;
            border-radius: 20px;
        }

        .login-form h1 {
            font-size: 2.2em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .login-form p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
        }

        /* --- กล่องแสดงข้อความ --- */
        .message-box {
            color: white;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 0.9em;
            border-left: 5px solid;
        }

        .error-box {
            background-color: rgba(231, 76, 60, 0.8);
            border-color: #c0392b;
        }

        .success-box {
            background-color: rgba(46, 204, 113, 0.8);
            border-color: #27ae60;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            transition: color 0.3s ease;
        }

        .form-input {
            width: 100%;
            padding: 14px 15px 14px 50px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: #ffffff;
            font-family: var(--font-family);
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.1);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
        }

        .form-input:focus+i {
            color: var(--primary-color);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: var(--button-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: var(--font-family);
            font-size: 1.1em;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:hover {
            background-color: var(--button-hover);
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.8);
        }

        .register-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            text-decoration: underline;
            color: #ffffff;
        }
    </style>

</head>

<body>

    <div class="container">
        <div class="logo">
            <img src="img/pt2.png" alt="Logo">
        </div>

        <div class="login-form">
            <h1>เข้าสู่ระบบ</h1>
            <p>กรุณากรอกข้อมูลเพื่อเข้าสู่บัญชีของคุณ</p>

            <?php
            if (!empty($error)) {
                echo "<div class='message-box error-box'>" . htmlspecialchars($error) . "</div>";
            }

            if (isset($_SESSION['registration_success'])) {
                echo "<div class='message-box success-box'>" . htmlspecialchars($_SESSION['registration_success']) . "</div>";
                unset($_SESSION['registration_success']);
            }
            ?>

            <form action="login.php" method="post">
                <div class="input-group">
                    <input type="text" name="username" class="form-input" placeholder="ชื่อผู้ใช้ หรือ อีเมล" value="<?php echo htmlspecialchars($username_input); ?>" required>
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="input-group">
                    <input type="password" name="password" class="form-input" placeholder="รหัสผ่าน" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
                <button type="submit" class="submit-btn">เข้าสู่ระบบ</button>
            </form>

            <div class="register-link">
                <p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
            </div>
        </div>
    </div>

</body>

</html>

