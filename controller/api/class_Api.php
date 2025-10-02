<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../../config/conn.php';

// Handle OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// FETCH ALL
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM classes ORDER BY id DESC");
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    echo json_encode($classes);
    exit;
}

// ADD NEW
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    // ✅ Validation
    if (
        empty($data['name']) ||
        empty($data['level']) ||
        empty($data['section']) ||
        empty($data['capacity']) ||
        empty($data['teacher']) ||
        empty($data['status'])
    ) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO classes (name, level, section, capacity, teacher, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssiss",
        $data['name'],
        $data['level'],
        $data['section'],
        $data['capacity'],
        $data['teacher'],
        $data['status']
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Class added"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error adding class"]);
    }
    exit;
}

// UPDATE CLASS
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);

    // ✅ Validation
    if (
        empty($data['id']) ||
        empty($data['name']) ||
        empty($data['level']) ||
        empty($data['section']) ||
        empty($data['capacity']) ||
        empty($data['teacher']) ||
        empty($data['status'])
    ) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE classes SET name=?, level=?, section=?, capacity=?, teacher=?, status=? WHERE id=?");
    $stmt->bind_param(
        "sssissi",
        $data['name'],
        $data['level'],
        $data['section'],
        $data['capacity'],
        $data['teacher'],
        $data['status'],
        $data['id']
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Class updated"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error updating class"]);
    }
    exit;
}

// DELETE CLASS
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'];

    if (empty($id)) {
        echo json_encode(["success" => false, "message" => "ID is required"]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM classes WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Class deleted"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error deleting class"]);
    }
    exit;
}
