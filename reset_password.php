<?php
session_start();
include "config/db.php";

$labels = [
    'admin_user' => 'Super Admin',
    'admin' => 'Receptionist',
    'student' => 'Student'
];

$loginLinks = [
    'admin_user' => 'admin/admin_login.php',
    'admin' => 'receptionist/receptionist_login.php',
    'student' => 'student_login.php'
];

$error = '';
$success = '';
$userType = 'student';
$email = '';
$isVerified = isset($_SESSION['password_reset_verified']) && is_array($_SESSION['password_reset_verified']);

if ($isVerified) {
    $userType = $_SESSION['password_reset_verified']['user_type'];
    $email = $_SESSION['password_reset_verified']['email'];

    if (!isset($labels[$userType])) {
        $userType = 'student';
    }
} else {
    $error = 'Please verify your OTP first to continue with password reset.';
}

if ($isVerified && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($password) || empty($confirmPassword)) {
        $error = 'Please fill both password fields.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and confirm password do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($userType === 'admin_user') {
            mysqli_query($conn, "UPDATE admin_users SET password='$hash' WHERE email='$email'");
        } elseif ($userType === 'admin') {
            mysqli_query($conn, "UPDATE admins SET password='$hash' WHERE email='$email'");
        } else {
            mysqli_query($conn, "UPDATE students SET password='$hash' WHERE email='$email'");
        }

        unset($_SESSION['password_reset_verified']);
        $success = 'Password updated successfully. <a href="' . $loginLinks[$userType] . '">Login now</a>.';
        $isVerified = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg,#0f2027,#203a43,#2c5364); min-height:100vh;">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 shadow border-0">
                <h3 class="text-center mb-3">Reset Password - <?= htmlspecialchars($labels[$userType]) ?></h3>

                <?php if ($email): ?>
                    <p class="text-center text-muted mb-3">Resetting password for <strong><?= htmlspecialchars($email) ?></strong></p>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <?php if ($isVerified && !$success): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Update Password</button>
                    </form>
                <?php else: ?>
                    <div class="text-center mt-3">
                        <a class="btn btn-outline-primary" href="forgot_password.php?user=<?= urlencode($userType) ?>">Go to OTP page</a>
                    </div>
                <?php endif; ?>

                <div class="mt-3 text-center">
                    <a href="<?= $loginLinks[$userType] ?>">Back to login</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>