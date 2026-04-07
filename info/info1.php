<?php
session_start();

// 1. รับค่าที่ส่งมาจากหน้า info.php ผ่าน URL (GET)
$hn = isset($_GET['hn']) ? $_GET['hn'] : '';
$transportation = isset($_GET['transportation']) ? $_GET['transportation'] : '';
$province = isset($_GET['province']) ? $_GET['province'] : '';
$hospital = isset($_GET['hospital']) ? $_GET['hospital'] : '';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anesthesia System - แบบสอบถาม</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css"> </head>
<body>

    <div class="main-wrapper">
        <header class="top-bar">
            <div>
                <i class="fa-solid fa-user-check me-2"></i>
                กำลังทำรายการ: HN <strong><?= htmlspecialchars($hn) ?></strong> 
                | วิธีมา: <strong><?= htmlspecialchars($transportation) ?></strong>
                <?php if($transportation == 'refer') echo " ($hospital $province)"; ?>
            </div>
        </header>

        <section class="content-card" style="margin-top: 20px;">
            <div class="info-container">
                <h2 style="color: #ffffff; margin-bottom: 20px;">
                    <i class="fa-solid fa-clipboard-question me-2 text-primary"></i> แบบสอบถามอาการนำ
                </h2>
                <hr class="divider">

                <form action="save_to_db.php" method="POST">
                    <input type="hidden" name="hn" value="<?= htmlspecialchars($hn) ?>">
                    <input type="hidden" name="transportation" value="<?= htmlspecialchars($transportation) ?>">
                    <input type="hidden" name="province" value="<?= htmlspecialchars($province) ?>">
                    <input type="hidden" name="hospital" value="<?= htmlspecialchars($hospital) ?>">

                    <div class="question-group" style="color: #fff; margin-bottom: 25px;">
                        <p style="font-size: 1.1em; margin-bottom: 10px;">1. มีอาการปวดศีรษะหรือไม่? (Headache)</p>
                        <div style="display: flex; gap: 20px;">
                            <label style="cursor: pointer;">
                                <input type="radio" name="headache" value="yes" required> ใช่ (Yes)
                            </label>
                            <label style="cursor: pointer;">
                                <input type="radio" name="headache" value="no"> ไม่ (No)
                            </label>
                        </div>
                    </div>

                    <div class="question-group" style="color: #fff; margin-bottom: 25px;">
                        <p style="font-size: 1.1em; margin-bottom: 10px;">2. ระดับความรู้สึกตัว (GCS)</p>
                        <input type="text" name="gcs_score" class="form-control-custom" placeholder="ระบุคะแนน GCS...">
                    </div>

                    <hr class="divider">

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <a href="info.php?hn=<?= htmlspecialchars($hn) ?>" class="btn-outline" style="color: #ccc; text-decoration: none;">
                            <i class="fa-solid fa-arrow-left me-2"></i> ย้อนกลับ
                        </a>
                        <button type="submit" class="btn-primary" style="background-color: #198754; padding: 12px 30px; border: none; border-radius: 8px; color: white; cursor: pointer;">
                            <i class="fa-solid fa-floppy-disk me-2"></i> บันทึกข้อมูลทั้งหมด
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

</body>
</html>