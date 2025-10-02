<?php
header('Content-Type: application/json');
require_once '../../config/conn.php';

$action = $_POST['action'] ?? '';

if ($action === 'fetch') {
    // Fetch all subjects with class name and teacher name with prefix
    $sql = "SELECT s.*, 
                   c.name AS class_name, 
                   CONCAT(
                       CASE WHEN t.gender='Male' THEN 'Mr. '
                            WHEN t.gender='Female' THEN 'Ms. '
                            ELSE '' 
                       END,
                       t.fullname
                   ) AS teacher_name
            FROM subjects s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN teachers t ON s.teacher_id = t.id
            ORDER BY s.id DESC";
    $result = $conn->query($sql);
    $subjects = [];
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    echo json_encode(['status'=>'success','data'=>$subjects]);
    exit;
}


if ($action === 'fetch_single') {
    $id = $_POST['id'] ?? '';
    if(empty($id)){
        echo json_encode(['status'=>'error','message'=>'ID is required']);
        exit;
    }
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $subject = $res->fetch_assoc();
    if($subject){
        echo json_encode(['status'=>'success','data'=>$subject]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Subject not found']);
    }
    $stmt->close();
    exit;
}

if ($action === 'add') {
    $name       = $_POST['name'] ?? '';
    $code       = $_POST['code'] ?? '';
    $class_id   = $_POST['class_id'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';
    $status     = $_POST['status'] ?? '';

    if(empty($name) || empty($code) || empty($class_id) || empty($teacher_id) || empty($status)) {
        echo json_encode(['status'=>'error','message'=>'All fields are required']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO subjects (name, code, class_id, teacher_id, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $code, $class_id, $teacher_id, $status);
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Subject added successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to add subject: '.$stmt->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'edit') {
    $id         = $_POST['id'] ?? '';
    $name       = $_POST['name'] ?? '';
    $code       = $_POST['code'] ?? '';
    $class_id   = $_POST['class_id'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';
    $status     = $_POST['status'] ?? '';

    if(empty($id) || empty($name) || empty($code) || empty($class_id) || empty($teacher_id) || empty($status)) {
        echo json_encode(['status'=>'error','message'=>'All fields are required']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE subjects SET name=?, code=?, class_id=?, teacher_id=?, status=? WHERE id=?");
    $stmt->bind_param("ssissi", $name, $code, $class_id, $teacher_id, $status, $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Subject updated successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to update subject: '.$stmt->error]);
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

    $stmt = $conn->prepare("DELETE FROM subjects WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Subject deleted successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to delete subject: '.$stmt->error]);
    }
    $stmt->close();
    exit;
}
?>
