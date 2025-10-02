<?php
// mark_attendance.php
$data = json_decode(file_get_contents('php://input'), true);

$teacher_id = $data['teacher_id'] ?? null;
$timestamp  = $data['timestamp'] ?? date('Y-m-d H:i:s');

if($teacher_id) {
    // Insert into attendance table
    $sql = "INSERT INTO teacher_attendance (teacher_id, attendance_date, created_at) 
            VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $teacher_id, $timestamp);
    $stmt->execute();
    
    echo json_encode(['success'=>true, 'message'=>'Attendance marked']);
} else {
    echo json_encode(['success'=>false, 'message'=>'Invalid data']);
}
?>
