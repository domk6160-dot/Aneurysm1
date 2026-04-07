<?php
// ไฟล์: get_patient_data.php
header('Content-Type: application/json');

// เชื่อมต่อฐานข้อมูล (อย่าลืมเปลี่ยนชื่อฐานข้อมูลให้ตรงของจริง)
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "aneurysm registry";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}
$conn->set_charset("utf8mb4");

if (isset($_GET['hn']) && !empty($_GET['hn'])) {
    $hn = $_GET['hn'];
    
    // ค้นหาข้อมูลจากตาราง patients
    $sql = "SELECT * FROM patients WHERE hn = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $hn);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        echo json_encode(["status" => "success", "patient" => $patient]);
    } else {
        echo json_encode(["status" => "not_found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No HN provided"]);
}

$conn->close();
?>