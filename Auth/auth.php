<?php
// auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/conn.php"; // Database connection

// Ensure connection is valid
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Prepare query with correct columns
$stmt = $conn->prepare("SELECT id, username, email, role, status FROM users WHERE id=? LIMIT 1");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

// Optional: check account status
if ($user['status'] !== "Active") {
    session_destroy();
    $_SESSION['error'] = "Your account is inactive. Contact admin.";
    header("Location: login.php");
    exit;
}
