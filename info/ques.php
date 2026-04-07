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
    <title>Anesthesia System - Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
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

        /* สำหรับ Dropdown Select */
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

        /* เปลี่ยนไอคอนปฏิทินเป็นสีขาว */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        /* สำหรับช่องที่ Readonly (เช่น อายุ) ให้สีต่างออกไปนิดหน่อย */
        .form-control-custom[readonly] {
            background-color: rgba(255, 255, 255, 0.02) !important;
            color: rgba(255, 255, 255, 0.6) !important;
            cursor: not-allowed;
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
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="../dashboard.php" class="nav-link <?= $page == 'dashboard' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../register.php" class="nav-link <?= $page == 'regis' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-plus"></i> <span>ลงทะเบียนผู้ป่วย</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../search.php" class="nav-link <?= $page == 'search' ? 'active' : ''; ?>">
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
        </ul>

        <div class="sidebar-footer">
            <a href="logout.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> <span>ออกจากระบบ</span>
            </a>
        </div>
    </nav>



    <div class="main-wrapper">
        <form id="fullRegistrationForm" action="save_all.php" method="POST">
            <input type="hidden" name="hn" value="<?= htmlspecialchars($hn) ?>">
            <input type="hidden" name="transportation" value="<?= htmlspecialchars($transportation) ?>">
            <input type="hidden" name="province" value="<?= htmlspecialchars($province) ?>">
            <input type="hidden" name="hospital" value="<?= htmlspecialchars($hospital) ?>">
            <header class="top-bar">
                <div>
                    <i class="fa-solid fa-user-check me-2"></i>
                    กำลังทำรายการ: HN <strong><?= htmlspecialchars($hn) ?></strong>
                    <strong><?= htmlspecialchars($transportation) ?></strong>
                    <?php if ($transportation == 'refer') echo " ($hospital $province)"; ?>
                </div>
            </header>

            <!-- 1. แบบสอบถามอาการนำ -->
            <section class="content-card mb-4">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-stethoscope me-2 text-primary"></i> 1. แบบสอบถามอาการนำ</h2>
                        <small class="text-muted">กรุณาระบุอาการที่พบเมื่อแรกรับผู้ป่วย</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. ปวดศีรษะอย่างรุนแรง </span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="symp_headache" value="yes" required> Yes</label>
                                <label class="radio-item"><input type="radio" name="symp_headache" value="no"> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">2. หมดสติ</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="symp_loc" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="symp_loc" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">3. ชัก</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="symp_seizure" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="symp_seizure" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">4. อ่อนเเรง</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="symp_weakness" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="symp_weakness" value="no" checked> No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>ข้อมูลส่วนบุคคล</span></div>

            <!-- 2. แบบสอบถามโรคประจำตัว -->
            <section class="content-card mb-4">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-heart-pulse me-2 text-danger"></i> 2. โรคประจำตัว</h2>
                        <small class="text-muted">ประวัติการเจ็บป่วยในอดีต (Underlying Diseases)</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. ความดันโลหิตสูง (HT)</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="ud_ht" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="ud_ht" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">2. เบาหวาน (DM)</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="ud_dm" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="ud_dm" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">3. โรคหัวใจ (Heart Disease)</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="ud_heart" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="ud_heart" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">4. ไขมันสูง (DLP)</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="ud_dlp" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="ud_dlp" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">5. อ้วน (Obesity)</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="ud_obesity" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="ud_obesity" value="no" checked> No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>พฤติกรรมเสี่ยง</span></div>

            <!-- 3. การใช้ยาเสพติด -->
            <section class="content-card mb-4">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-smoking me-2 text-warning"></i> 3. การใช้ยาเสพติด</h2>
                        <small class="text-muted">ประวัติการใช้สารเสพติดและพฤติกรรมเสี่ยง</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. บุหรี่</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_smoke" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_smoke" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">2. ใบจาก</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_baichak" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_baichak" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">3. ยาบ้า</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_yaba" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_yaba" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">4. เฮโรอีน</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_heroin" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_heroin" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">5. กระท่อม</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_kratom" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_kratom" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">6. กัญชา</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_marijuana" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_marijuana" value="no" checked> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">7. ไอซ์</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="sub_ice" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="sub_ice" value="no" checked> No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="section-divider"><span>อาการที่พบเมื่อแรกรับผู้ป่วย</span></div>

            <!-- 4. Brain Cf -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-clipboard-list me-2 text-primary"></i> 4. Brain Cf</h2>
                        <small class="text-muted">กรุณาระบุอาการที่พบเมื่อแรกรับผู้ป่วย</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. Hydrocephalus</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="s1" value="yes" required> Yes</label>
                                <label class="radio-item"><input type="radio" name="s1" value="no"> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">2. IVH</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="s2" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="s2" value="no"> No</label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">3. Thick SXH</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="s3" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="s3" value="no"> No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>การรักษาที่ได้รับ</span></div>

            <!-- 5. การรักษา -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-hand-holding-medical me-2 text-primary"></i> 5. การรักษา</h2>
                        <small class="text-muted">กรุณาระบุรูปแบบการรักษาที่ได้รับ</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. Clipping Aneurysm</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="clipping" value="yes" required> Yes</label>
                                <label class="radio-item"><input type="radio" name="clipping" value="no"> No</label>
                            </div>
                        </div>

                        <div class="symptom-row" style="flex-direction: column; align-items: flex-start; gap: 10px;">
                            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                                <span class="symptom-label">2. Coil Embolization</span>
                                <div class="radio-group">
                                    <label class="radio-item">
                                        <input type="radio" name="coil_embolization" value="yes" onclick="toggleCoilDetails(true)"> Yes
                                    </label>
                                    <label class="radio-item">
                                        <input type="radio" name="coil_embolization" value="no" onclick="toggleCoilDetails(false)" checked> No
                                    </label>
                                </div>
                            </div>

                            <div id="coil-details" style="display: none; width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 8px; margin-top: 5px;">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div class="info-item">
                                        <label style="color: #0d6efd; font-size: 0.85em;">รูปแบบการทำ Coil</label>
                                        <select name="coil_type" class="form-control-custom">
                                            <option value="">-- เลือกประเภท --</option>
                                            <option value="simple">Simple Coil Embolization</option>
                                            <option value="stent_assisted">Stent Assisted Coil Embolization</option>
                                            <option value="flow_diverter">Flow Diverter Stent</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <div class="info-item">
                                        <label style="color: #0d6efd; font-size: 0.85em;">จำนวน Coil (ชิ้น)</label>
                                        <select name="coil_count" class="form-control-custom">
                                            <option value="">-- เลือกจำนวน --</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="symptom-row">
                            <span class="symptom-label">3. EVO</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="evo" value="yes" required> Yes</label>
                                <label class="radio-item"><input type="radio" name="evo" value="no"> No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>รอยโรคและการตรวจพบทางหลอดเลือด</span></div>

            <!-- 6. Aneurysm Details -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-brain me-2 text-primary"></i> 6. Aneurysm Details</h2>
                        <small class="text-muted">ข้อมูลรอยโรคและการตรวจพบทางหลอดเลือด</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="aneurysm-group mb-4" style="background: rgba(13, 110, 253, 0.05); padding: 15px; border-radius: 10px; border-left: 4px solid #0d6efd;">
                        <h5 class="text-primary mb-3" style="margin-top:0;"><i class="fa-solid fa-circle-dot me-2"></i> 1. Primary</h5>
                        <div class="grid-row">

                            <div class="info-item">
                                <label>Lesion</label>
                                <select name="primary_lesion" class="form-control-custom">
                                    <option value="">-- เลือก 1-10 --</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="info-item">
                                <label>ลักษณะ</label>
                                <select name="primary_appearance" class="form-control-custom">
                                    <option value="">-- เลือก --</option>
                                    <option value="Sacular">Sacular</option>
                                    <option value="Fusiform">Fusiform</option>
                                    <option value="Mycotic">Mycotic</option>
                                    <option value="Pseudo">Pseudo</option>
                                    <option value="Blister">Blister</option>
                                </select>
                            </div>
                            <div class="info-item">
                                <label>ชนิด</label>
                                <select name="primary_type" class="form-control-custom">
                                    <option value="Unruptured">Unruptured</option>
                                    <option value="Ruptured">Ruptured</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="aneurysm-group mb-4" style="background: rgba(255, 255, 255, 0.05); padding: 15px; border-radius: 10px;">
                        <h5 class="text-white mb-3" style="margin-top:0;"><i class="fa-solid fa-vial me-2"></i> 2. Vessel</h5>
                        <div class="grid-row">
                            <div class="info-item">
                                <label>หลอดเลือดที่พบ</label>
                                <select name="vessel_name" class="form-control-custom">
                                    <option value="">-- เลือกหลอดเลือด --</option>
                                    <option value="ACOA">Anterior Communicating Artery (ACoA)</option>
                                    <option value="PCOA">Posterior Communicating Artery (PCoA)</option>
                                    <option value="MCA">Middle Cerebral Artery (MCA)</option>
                                    <option value="ICA">Internal Carotid Artery (ICA)</option>
                                    <option value="BAS">Basilar (BAS)</option>
                                    <option value="ACA">Anterior Choroidal Artery (ACA)</option>
                                    <option value="PICA">Posterior Inferior Cerebellar Artery (PICA)</option>
                                    <option value="OA">Ophthalmic Artery</option>
                                </select>
                            </div>
                            <div class="info-item">
                                <label>ขนาด (Size in mm)</label>
                                <input type="number" name="vessel_size" step="0.1" class="form-control-custom" placeholder="เช่น 5.5">
                            </div>
                        </div>
                    </div>

                    <div class="aneurysm-group" style="background: rgba(108, 117, 125, 0.1); padding: 15px; border-radius: 10px; border-left: 4px solid #6c757d;">
                        <h5 class="text-muted mb-3" style="margin-top:0;"><i class="fa-solid fa-circle-plus me-2"></i> 3. Secondary</h5>
                        <div class="grid-row">
                            <div class="info-item">
                                <label>Lesion</label>
                                <select name="secondary_lesion" class="form-control-custom">
                                    <option value="">-- เลือก 1-10 --</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="info-item">
                                <label>1. Unruptured</label>
                                <div class="radio-group" style="margin-top: 5px;">
                                    <label class="radio-item"><input type="radio" name="sec_unruptured" value="yes"> Yes</label>
                                    <label class="radio-item"><input type="radio" name="sec_unruptured" value="no" checked> No</label>
                                </div>
                            </div>
                            <div class="info-item">
                                <label>2. Ruptured</label>
                                <div class="radio-group" style="margin-top: 5px;">
                                    <label class="radio-item"><input type="radio" name="sec_ruptured" value="yes"> Yes</label>
                                    <label class="radio-item"><input type="radio" name="sec_ruptured" value="no" checked> No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>การดูแลและอาการหลังได้รับการรักษา</span></div>

            <!-- 7. Post Treatment -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-notes-medical me-2 text-primary"></i> 7. Post Treatment</h2>
                        <small class="text-muted">ข้อมูลการดูแลและอาการหลังได้รับการรักษา</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row" style="background: rgba(255, 255, 255, 0.05);">
                            <span class="symptom-label">1. SBP at ward post Tx</span>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <input type="number" name="sbp_post_tx" class="form-control-custom" style="width: 100px; text-align: center;" placeholder="ค่า SBP">
                                <span style="color: #adb5bd;">mmHg</span>
                            </div>
                        </div>

                        <div class="symptom-row">
                            <span class="symptom-label">2. Angiographic Vasospasm</span>
                            <div class="radio-group">
                                <label class="radio-item"><input type="radio" name="angio_vasospasm" value="yes"> Yes</label>
                                <label class="radio-item"><input type="radio" name="angio_vasospasm" value="no" checked> No</label>
                            </div>
                        </div>

                        <div class="aneurysm-group mb-3" style="padding: 10px 0; border-radius: 0; border: none;">
                            <span class="symptom-label" style="display: block; margin-bottom: 10px;">3. Clinical Vasospasm</span>
                            <div class="symptom-row" style="background: transparent; border-bottom: 1px solid #333; border-radius: 0;">
                                <span class="symptom-label" style="font-weight: normal;">1) อ่อนแรง (Weakness)</span>
                                <div class="radio-group">
                                    <label class="radio-item"><input type="radio" name="cv_weakness" value="yes"> Yes</label>
                                    <label class="radio-item"><input type="radio" name="cv_weakness" value="no" checked> No</label>
                                </div>
                            </div>
                            <div class="symptom-row" style="background: transparent; border-bottom: 1px solid #333; border-radius: 0;">
                                <span class="symptom-label" style="font-weight: normal;">2) ซึม (Drowsiness)</span>
                                <div class="radio-group">
                                    <label class="radio-item"><input type="radio" name="cv_drowsiness" value="yes"> Yes</label>
                                    <label class="radio-item"><input type="radio" name="cv_drowsiness" value="no" checked> No</label>
                                </div>
                            </div>
                            <div class="symptom-row" style="background: transparent; border-radius: 0;">
                                <span class="symptom-label" style="font-weight: normal;">3) Elevate SBP on baseline (>20 mmHg)</span>
                                <div class="radio-group">
                                    <label class="radio-item"><input type="radio" name="cv_sbp_elevate" value="yes"> Yes</label>
                                    <label class="radio-item"><input type="radio" name="cv_sbp_elevate" value="no" checked> No</label>
                                </div>
                            </div>
                        </div>

                        <div class="aneurysm-group mb-3" style="padding: 10px 0; border-radius: 0; border: none;">
                            <span class="symptom-label" style="display: block; margin-bottom: 15px;">4. Drug (การใช้ยา)</span>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="info-item">
                                    <label style="color: #adb5bd;">1. ใช้ Nimotop</label>
                                    <div class="radio-group">
                                        <label class="radio-item"><input type="radio" name="drug_nimotop" value="yes"> Yes</label>
                                        <label class="radio-item"><input type="radio" name="drug_nimotop" value="no" checked> No</label>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <label style="color: #adb5bd;">2. ได้ Gelofusine</label>
                                    <div class="radio-group">
                                        <label class="radio-item"><input type="radio" name="drug_gelofusine" value="yes"> Yes</label>
                                        <label class="radio-item"><input type="radio" name="drug_gelofusine" value="no" checked> No</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>ระบุสถานะการจำหน่ายผู้ป่วย</span></div>

            <!-- 8. Discharge Type -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-door-open me-2 text-primary"></i> 8. Discharge Type</h2>
                        <small class="text-muted">กรุณาระบุสถานะการจำหน่ายผู้ป่วย (เลือกได้ 1 รายการ)</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="symptom-row">
                            <span class="symptom-label">1. Refer Back (ส่งกลับโรงพยาบาลต้นทาง)</span>
                            <div class="radio-group">
                                <label class="radio-item">
                                    <input type="radio" name="discharge_type" value="refer_back" required> เลือก
                                </label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">2. กลับบ้าน (Discharge Home)</span>
                            <div class="radio-group">
                                <label class="radio-item">
                                    <input type="radio" name="discharge_type" value="home"> เลือก
                                </label>
                            </div>
                        </div>
                        <div class="symptom-row">
                            <span class="symptom-label">3. เสียชีวิต (Death)</span>
                            <div class="radio-group">
                                <label class="radio-item">
                                    <input type="radio" name="discharge_type" value="death"> เลือก
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="section-divider"><span>ติดตามผล</span></div>

            <!-- 9. Follow-up -->
            <section class="content-card">
                <div class="info-container">
                    <div class="mb-4">
                        <h2 style="margin:0; color: #ffffff;"><i class="fa-solid fa-user-clock me-2 text-primary"></i> 9. Follow-up</h2>
                        <small class="text-muted">การติดตามผล</small>
                    </div>
                    <hr class="divider">
                    <br>

                    <div class="symptom-list">
                        <div class="info-item">
                            <label>MKS at 1 mo</label>
                            <select name="mks_1_mo" class="form-control-custom">
                                <option value="">-- เลือก 1-6 --</option>
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="symptom-row" style="flex-direction: column; align-items: flex-start; gap: 10px; background: rgba(255, 255, 255, 0.02); padding: 15px; border-radius: 8px;">
                            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                                <span class="symptom-label">Recurrent Aneurysm</span>
                                <div class="radio-group">
                                    <label class="radio-item">
                                        <input type="radio" name="recurrent_yn" value="yes" onclick="toggleRecurrent(true)"> Yes
                                    </label>
                                    <label class="radio-item">
                                        <input type="radio" name="recurrent_yn" value="no" onclick="toggleRecurrent(false)" checked> No
                                    </label>
                                </div>
                            </div>

                            <div id="recurrent-input-box" style="display: none; width: 100%; margin-top: 10px; border-top: 1px solid #444; padding-top: 15px;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <label style="color: #0d6efd; margin-bottom: 0;">Recurrent ที่เวลา:</label>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="number" name="recurrent_months" class="form-control-custom" style="width: 80px; text-align: center;" placeholder="0">
                                        <span style="color: #adb5bd;">เดือนหลังรักษา</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <label>หัตถการที่ทำเพิ่ม</label>
                            <select name="additional_procedure" class="form-control-custom">
                                <option value="">-- เลือก --</option>
                                <option value="Other">Other</option>
                                <option value="Follow-up">Follow-up</option>
                                <option value="Simple coil">Simple coil</option>
                                <option value="Stent assisted coil">Stent assisted coil</option>
                                <option value="Flow diverter stent">Flow diverter stent</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="bottom-action-bar">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <a href="info.php?hn=<?= htmlspecialchars($hn) ?>" class="btn-outline" style="color: #ccc; text-decoration: none;">
                            <i class="fa-solid fa-arrow-left me-2"></i> ย้อนกลับ
                        </a>
                        <button type="submit" class="btn-primary"
                            style="background-color:#198754; padding:12px 30px; border:none; border-radius:8px; color:white; cursor:pointer; float:right;">
                            <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูลทั้งหมด
                        </button>
                    </div>
                </div>
            </section>

        </form>
    </div>


    <script>
        function toggleCoilDetails(show) {
            const detailBox = document.getElementById('coil-details');
            if (show) {
                detailBox.style.display = 'block';
            } else {
                detailBox.style.display = 'none';
                // (Optional) ล้างค่าในช่องเมื่อเลือก No
                document.querySelector('select[name="coil_type"]').value = '';
                document.querySelector('select[name="coil_count"]').value = '';
            }
        }

        function toggleRecurrent(show) {
            const recurrentBox = document.getElementById('recurrent-input-box');
            if (show) {
                recurrentBox.style.display = 'block';
            } else {
                recurrentBox.style.display = 'none';
                // (Optional) ล้างค่าในช่องเมื่อเลือก No
                document.querySelector('input[name="recurrent_months"]').value = '';
            }
        }
    </script>


</body>

</html>
<!-- 5. การรักษา -->
<script>
    function toggleCoilDetails(show) {
        const detailBox = document.getElementById('coil-details');
        if (show) {
            detailBox.style.display = 'block';
            // เพิ่ม Animation เล็กน้อยถ้าต้องการ
            detailBox.style.animation = 'fadeIn 0.3s';
        } else {
            detailBox.style.display = 'none';
        }
    }
</script>

<!-- 8. Follow-up -->
<script>
    function toggleRecurrent(isYes) {
        const inputBox = document.getElementById('recurrent-input-box');
        if (isYes) {
            inputBox.style.display = 'block';
            inputBox.style.animation = 'fadeIn 0.3s';
        } else {
            inputBox.style.display = 'none';
        }
    }
</script>