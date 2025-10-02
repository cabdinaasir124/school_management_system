<?php
require_once '../../config/conn.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action == 'fetch') {
    $sql = "SELECT * FROM teachers ORDER BY id DESC";
    $result = $conn->query($sql);
    $teachers = [];

    while ($row = $result->fetch_assoc()) {
        $teachers[] = $row;
    }

    echo json_encode(['status' => 'success', 'data' => $teachers]);
    exit;
}

if ($action == 'fetch_single') {
    $id = $_POST['id'];
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();

    if ($teacher) {
        echo json_encode(['status' => 'success', 'data' => $teacher]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Teacher not found']);
    }
    exit;
}

if ($action == 'add') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $salary = $_POST['salary'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO teachers (fullname,email,phone,gender,date_of_birth,specialization,qualification,salary,address,status) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssiss", $fullname, $email, $phone, $gender, $dob, $specialization, $qualification, $salary, $address, $status);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Teacher added successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add teacher']);
    }
    exit;
}

if ($action == 'update') {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $salary = $_POST['salary'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE teachers SET fullname=?, email=?, phone=?, gender=?, date_of_birth=?, specialization=?, qualification=?, salary=?, address=?, status=? WHERE id=?");
    $stmt->bind_param("sssssssissi", $fullname, $email, $phone, $gender, $dob, $specialization, $qualification, $salary, $address, $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Teacher updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update teacher']);
    }
    exit;
}

if ($action == 'delete') {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Teacher deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete teacher']);
    }
    exit;
}
?>
