<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host = 'localhost';
$dbname = 'aneurysm registry'; 
$username = 'root'; 
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ตรวจสอบว่ามีการส่งข้อมูลมาแบบ POST หรือไม่
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // รับค่า HN (จำเป็นต้องมี)
        $hn = $_POST['hn'] ?? null;
        
        if (empty($hn)) {
            die("เกิดข้อผิดพลาด: ไม่พบรหัส HN กรุณากลับไปตรวจสอบข้อมูล");
        }

        // เตรียมข้อมูลที่รับมาจากฟอร์ม (ใช้ ?? เพื่อป้องกัน error กรณีไม่ได้ส่งค่ามา)
        $data = [
            ':hn' => $hn,
            
            // 1. อาการนำ
            ':symp_headache' => $_POST['symp_headache'] ?? 'no',
            ':symp_loc' => $_POST['symp_loc'] ?? 'no',
            ':symp_seizure' => $_POST['symp_seizure'] ?? 'no',
            ':symp_weakness' => $_POST['symp_weakness'] ?? 'no',
            
            // 2. โรคประจำตัว
            ':ud_ht' => $_POST['ud_ht'] ?? 'no',
            ':ud_dm' => $_POST['ud_dm'] ?? 'no',
            ':ud_heart' => $_POST['ud_heart'] ?? 'no',
            ':ud_dlp' => $_POST['ud_dlp'] ?? 'no',
            ':ud_obesity' => $_POST['ud_obesity'] ?? 'no',
            
            // 3. ยาเสพติด
            ':sub_smoke' => $_POST['sub_smoke'] ?? 'no',
            ':sub_baichak' => $_POST['sub_baichak'] ?? 'no',
            ':sub_yaba' => $_POST['sub_yaba'] ?? 'no',
            ':sub_heroin' => $_POST['sub_heroin'] ?? 'no',
            ':sub_kratom' => $_POST['sub_kratom'] ?? 'no',
            ':sub_marijuana' => $_POST['sub_marijuana'] ?? 'no',
            ':sub_ice' => $_POST['sub_ice'] ?? 'no',
            
            // 4. Brain Cf
            ':s1' => $_POST['s1'] ?? 'no',
            ':s2' => $_POST['s2'] ?? 'no',
            ':s3' => $_POST['s3'] ?? 'no',
            
            // 5. การรักษา
            ':clipping' => $_POST['clipping'] ?? 'no',
            ':coil_embolization' => $_POST['coil_embolization'] ?? 'no',
            ':coil_type' => $_POST['coil_type'] ?? null,
            ':coil_count' => !empty($_POST['coil_count']) ? $_POST['coil_count'] : null,
            ':evo' => $_POST['evo'] ?? 'no',
            
            // 6. Aneurysm
            ':primary_lesion' => $_POST['primary_lesion'] ?? null,
            ':primary_appearance' => $_POST['primary_appearance'] ?? null,
            ':primary_type' => $_POST['primary_type'] ?? null,
            ':vessel_name' => $_POST['vessel_name'] ?? null,
            ':vessel_size' => !empty($_POST['vessel_size']) ? $_POST['vessel_size'] : null,
            ':secondary_lesion' => $_POST['secondary_lesion'] ?? null,
            ':sec_unruptured' => $_POST['sec_unruptured'] ?? 'no',
            ':sec_ruptured' => $_POST['sec_ruptured'] ?? 'no',
            
            // 7. Post Treatment
            ':sbp_post_tx' => !empty($_POST['sbp_post_tx']) ? $_POST['sbp_post_tx'] : null,
            ':angio_vasospasm' => $_POST['angio_vasospasm'] ?? 'no',
            ':cv_weakness' => $_POST['cv_weakness'] ?? 'no',
            ':cv_drowsiness' => $_POST['cv_drowsiness'] ?? 'no',
            ':cv_sbp_elevate' => $_POST['cv_sbp_elevate'] ?? 'no',
            ':drug_nimotop' => $_POST['drug_nimotop'] ?? 'no',
            ':drug_gelofusine' => $_POST['drug_gelofusine'] ?? 'no',
            
            // 8. Discharge Type
            ':discharge_type' => $_POST['discharge_type'] ?? null,
            
            // 9. Follow-up
            ':mks_1_mo' => $_POST['mks_1_mo'] ?? null
        ];

        // คำสั่ง SQL
        $sql = "INSERT INTO patient_assessments (
            hn, symp_headache, symp_loc, symp_seizure, symp_weakness,
            ud_ht, ud_dm, ud_heart, ud_dlp, ud_obesity,
            sub_smoke, sub_baichak, sub_yaba, sub_heroin, sub_kratom, sub_marijuana, sub_ice,
            s1, s2, s3,
            clipping, coil_embolization, coil_type, coil_count, evo,
            primary_lesion, primary_appearance, primary_type, vessel_name, vessel_size, secondary_lesion, sec_unruptured, sec_ruptured,
            sbp_post_tx, angio_vasospasm, cv_weakness, cv_drowsiness, cv_sbp_elevate, drug_nimotop, drug_gelofusine,
            discharge_type, mks_1_mo
        ) VALUES (
            :hn, :symp_headache, :symp_loc, :symp_seizure, :symp_weakness,
            :ud_ht, :ud_dm, :ud_heart, :ud_dlp, :ud_obesity,
            :sub_smoke, :sub_baichak, :sub_yaba, :sub_heroin, :sub_kratom, :sub_marijuana, :sub_ice,
            :s1, :s2, :s3,
            :clipping, :coil_embolization, :coil_type, :coil_count, :evo,
            :primary_lesion, :primary_appearance, :primary_type, :vessel_name, :vessel_size, :secondary_lesion, :sec_unruptured, :sec_ruptured,
            :sbp_post_tx, :angio_vasospasm, :cv_weakness, :cv_drowsiness, :cv_sbp_elevate, :drug_nimotop, :drug_gelofusine,
            :discharge_type, :mks_1_mo
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        // บันทึกสำเร็จ
        echo "<script>
                alert('บันทึกข้อมูลสำเร็จเรียบร้อย');
                window.location.href = 'index.php'; // เปลี่ยนกลับไปหน้าที่คุณต้องการ
              </script>";
    }

} catch(PDOException $e) {
    die("เกิดข้อผิดพลาดในการเชื่อมต่อหรือบันทึกข้อมูล: " . $e->getMessage());
}
?>