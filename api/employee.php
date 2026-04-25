<?php
include_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // ดึงข้อมูลพนักงานทั้งหมด
    $query = "SELECT * FROM employees ORDER BY id DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($employees);

} elseif ($method == 'POST') {
    // รับข้อมูลจาก Vue.js (JSON)
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->fullname) && !empty($data->email)) {
        $query = "INSERT INTO employees (fullname, position, email, phone) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if($stmt->execute([$data->fullname, $data->position, $data->email, $data->phone])) {
            echo json_encode(["message" => "บันทึกข้อมูลเรียบร้อยแล้ว"]);
        } else {
            echo json_encode(["message" => "ไม่สามารถบันทึกข้อมูลได้"]);
        }
    }
}
?>