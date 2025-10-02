<?php
header('Content-Type: application/json');
require_once '../../config/conn.php';

$action = $_POST['action'] ?? '';

if ($action === 'fetch') {
    // Fetch all time table entries with class, subject, teacher names
    $sql = "SELECT tt.*, 
                   c.name AS class_name, 
                   s.name AS subject_name, 
                   t.fullname AS teacher_name,
                   t.gender AS teacher_gender
            FROM time_tables tt
            LEFT JOIN classes c ON tt.class_id = c.id
            LEFT JOIN subjects s ON tt.subject_id = s.id
            LEFT JOIN teachers t ON tt.teacher_id = t.id
            ORDER BY tt.id DESC";
    $result = $conn->query($sql);
    $ttList = [];
    while ($row = $result->fetch_assoc()) {
        // Add prefix to teacher
        $row['teacher_name'] = ($row['teacher_gender'] === 'Male' ? 'Mr. ' : 'Ms. ') . $row['teacher_name'];
        $ttList[] = $row;
    }
    echo json_encode(['status'=>'success','data'=>$ttList]);
    exit;
}

if ($action === 'fetch_single') {
    $id = $_POST['id'] ?? '';
    if(empty($id)){
        echo json_encode(['status'=>'error','message'=>'ID is required']);
        exit;
    }
    $stmt = $conn->prepare("SELECT * FROM time_tables WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $tt = $res->fetch_assoc();
    if($tt){
        echo json_encode(['status'=>'success','data'=>$tt]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Time table entry not found']);
    }
    $stmt->close();
    exit;
}

if ($action === 'add') {
    $day        = $_POST['day'] ?? '';
    $class_id   = $_POST['class_id'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time   = $_POST['end_time'] ?? '';
    $status     = $_POST['status'] ?? '';

    if(empty($day) || empty($class_id) || empty($subject_id) || empty($teacher_id) || empty($start_time) || empty($end_time) || empty($status)){
        echo json_encode(['status'=>'error','message'=>'All fields are required']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO time_tables (day, class_id, subject_id, teacher_id, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if(!$stmt){
        echo json_encode(['status'=>'error','message'=>'Prepare failed: '.$conn->error]);
        exit;
    }

    $stmt->bind_param("siissss", $day, $class_id, $subject_id, $teacher_id, $start_time, $end_time, $status);

    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Time table entry added successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to add: '.$stmt->error]);
    }

    $stmt->close();
    exit;
}


if ($action === 'edit') {
    $id         = $_POST['id'] ?? '';
    $day        = $_POST['day'] ?? '';
    $class_id   = $_POST['class_id'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time   = $_POST['end_time'] ?? '';
    $status     = $_POST['status'] ?? '';

    if(empty($id) || empty($day) || empty($class_id) || empty($subject_id) || empty($teacher_id) || empty($start_time) || empty($end_time) || empty($status)){
        echo json_encode(['status'=>'error','message'=>'All fields are required']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE time_tables SET day=?, class_id=?, subject_id=?, teacher_id=?, start_time=?, end_time=?, status=? WHERE id=?");
    $stmt->bind_param("siissssi", $day, $class_id, $subject_id, $teacher_id, $start_time, $end_time, $status, $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Time table entry updated successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to update: '.$stmt->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'delete') {
    $id = $_POST['id'] ?? '';
    if(empty($id)){
        echo json_encode(['status'=>'error','message'=>'ID is required']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM time_tables WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Time table entry deleted successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to delete: '.$stmt->error]);
    }
    $stmt->close();
    exit;
}
?>
