<?php
session_start();
require_once "../config/conn.php"; // Database connection

if (!isset($_SESSION['otp_user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['otp_user'];
$error = "";

// Handle OTP form submission
if (isset($_POST['verify'])) {
    $otp_input = trim($_POST['otp']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $current_time = date("Y-m-d H:i:s");

        if ($user['otp_code'] == $otp_input && $current_time <= $user['otp_expiry']) {
            // OTP valid, log user in
            $_SESSION['user_id'] = $user['id'];
            unset($_SESSION['otp_user']);

            // Clear OTP in DB
            $clear = $conn->prepare("UPDATE users SET otp_code=NULL, otp_expiry=NULL WHERE id=?");
            $clear->bind_param("i", $user_id);
            $clear->execute();

            header("Location: ../Admin/");
            exit;
        } else {
            $error = "Invalid or expired OTP.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP - Preskool</title>
<link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="main-wrapper login-body">
    <div class="login-wrapper">
        <div class="container">
            <div class="loginbox">
                <div class="login-left">
                    <img class="img-fluid" src="../assets/img/login.png" alt="Logo">
                </div>
                <div class="login-right">
                    <div class="login-right-wrap">
                        <h1>Verify OTP</h1>
                        <p class="account-subtitle">Enter the OTP sent to your email.</p>

                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="form-group mb-3">
                                <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
                            </div>
                            <button type="submit" name="verify" class="btn btn-primary w-100">Verify OTP</button>
                        </form>

                        <p class="text-center mt-3">
                            Didn't receive OTP? <a href="login.php">Resend</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/jquery-3.6.0.min.js"></script>
<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
