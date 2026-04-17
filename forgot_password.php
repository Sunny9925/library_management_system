<?php
session_start();
include "config/db.php";
include_once "config/mail.php";

$userType = isset($_POST['user_type']) ? $_POST['user_type'] : (isset($_GET['user']) ? $_GET['user'] : 'student');
$validTypes = ['admin_user', 'admin', 'student'];
if (!in_array($userType, $validTypes, true)) {
    $userType = 'student';
}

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

function sendOtpMail($email, $otp, $accountLabel)
{
    $subject = 'Library LMS Password Reset OTP';
    $body = "
    <html>
        <head>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    padding: 20px;
                    color: #333;
                }
                .email-container {
                    max-width: 600px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                    overflow: hidden;
                }
                .header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 40px 20px;
                    text-align: center;
                }
                .header h1 {
                    font-size: 28px;
                    margin-bottom: 10px;
                    font-weight: 700;
                }
                .header p {
                    font-size: 14px;
                    opacity: 0.9;
                    letter-spacing: 1px;
                }
                .content {
                    padding: 40px 30px;
                }
                .greeting {
                    font-size: 16px;
                    margin-bottom: 20px;
                    color: #555;
                    line-height: 1.6;
                }
                .otp-section {
                    background: linear-gradient(135deg, #f5f7fa 0%, #eff5ff 100%);
                    border-left: 4px solid #667eea;
                    padding: 20px;
                    margin: 25px 0;
                    border-radius: 8px;
                    text-align: center;
                }
                .otp-label {
                    font-size: 14px;
                    color: #666;
                    margin-bottom: 10px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                    font-weight: 600;
                }
                .otp-code {
                    font-size: 48px;
                    color: #667eea;
                    font-weight: bold;
                    letter-spacing: 8px;
                    font-family: 'Courier New', monospace;
                    margin: 15px 0;
                    word-break: break-all;
                }
                .otp-info {
                    font-size: 14px;
                    color: #888;
                    margin-top: 15px;
                    line-height: 1.6;
                }
                .validity-badge {
                    display: inline-block;
                    background: #ff6b6b;
                    color: white;
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                    margin-top: 10px;
                }
                .warning-section {
                    background: #fff3cd;
                    border-left: 4px solid #ffc107;
                    padding: 15px;
                    margin: 25px 0;
                    border-radius: 8px;
                    font-size: 14px;
                    color: #856404;
                    line-height: 1.6;
                }
                .footer {
                    background: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    font-size: 12px;
                    color: #999;
                    border-top: 1px solid #e9ecef;
                }
                .footer p {
                    margin: 5px 0;
                }
                .social-links {
                    margin-top: 10px;
                }
                .social-links a {
                    display: inline-block;
                    margin: 0 8px;
                    color: #667eea;
                    text-decoration: none;
                    font-size: 12px;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <h1>🔐 Password Reset</h1>
                    <p>Library LMS</p>
                </div>
                <div class='content'>
                    <div class='greeting'>
                        Hello,
                    </div>
                    <div class='greeting'>
                        We received a request to reset your <strong>{$accountLabel}</strong> password. Use the OTP below to proceed with your password reset.
                    </div>
                    <div class='otp-section'>
                        <div class='otp-label'>Your One-Time Password (OTP)</div>
                        <div class='otp-code'>{$otp}</div>
                        <div class='otp-info'>
                            <strong>Valid for 10 minutes</strong> • Can be used only once
                        </div>
                        <div class='validity-badge'>⏱️ Expires in 10 Minutes</div>
                    </div>
                    <div class='otp-info'>
                        <strong>Steps to reset your password:</strong>
                        <div style='margin-top: 10px; line-height: 1.8;'>
                            1. Enter this OTP on the password reset page<br>
                            2. Create a new strong password<br>
                            3. Confirm the password<br>
                            4. You're all set!
                        </div>
                    </div>
                    <div class='warning-section'>
                        <strong>⚠️ Security Notice:</strong> If you did not request this password reset, please ignore this email. Do not share this OTP with anyone.
                    </div>
                </div>
                <div class='footer'>
                    <p><strong>Library LMS</strong></p>
                    <p>This is an automated email. Please do not reply to this message.</p>
                    <p>© 2026 Library Management System. All rights reserved.</p>
                </div>
            </div>
        </body>
    </html>
    ";

    return sendGmailSmtpMail($email, $subject, $body);
}

$message = '';
$error = '';
$pendingEmail = '';
$showOtpForm = false;

mysqli_query($conn, "DELETE FROM password_resets WHERE expires_at < NOW()");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : 'send_otp';
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $pendingEmail = $email;
    $showOtpForm = true;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
        $showOtpForm = false;
    } else {
        if ($action === 'send_otp') {
            if ($userType === 'admin_user') {
                $query = mysqli_query($conn, "SELECT admin_id FROM admin_users WHERE email='$email' LIMIT 1");
            } elseif ($userType === 'admin') {
                $query = mysqli_query($conn, "SELECT admin_id FROM admins WHERE email='$email' LIMIT 1");
            } else {
                $query = mysqli_query($conn, "SELECT student_id FROM students WHERE email='$email' LIMIT 1");
            }

            if ($query && mysqli_num_rows($query) === 1) {
                $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $mailResult = sendOtpMail($email, $otp, $labels[$userType]);

                if (!empty($mailResult['success'])) {
                    mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email' AND user_type='$userType'");
                    mysqli_query($conn, "INSERT INTO password_resets (email, token, user_type, expires_at) VALUES ('$email', '$otp', '$userType', DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
                    $message = 'A 6-digit OTP has been sent to your email address. Enter it below to continue.';
                } else {
                    $mailError = trim((string) ($mailResult['error'] ?? ''));

                    if (stripos($mailError, 'not configured') !== false) {
                        $error = 'Please update config/mail.php with your Gmail address and App Password before requesting an OTP.';
                    } elseif (stripos($mailError, 'authenticate') !== false || stripos($mailError, 'BadCredentials') !== false || stripos($mailError, 'Username and Password not accepted') !== false) {
                        $error = 'Gmail rejected the login. Use your real Gmail address and a 16-character App Password in config/mail.php.';
                    } elseif ($mailError !== '') {
                        $error = 'OTP email could not be sent right now: ' . $mailError;
                    } else {
                        $error = 'OTP email could not be sent right now. Please check Gmail SMTP settings in config/mail.php and try again.';
                    }

                    $showOtpForm = false;
                }
            } else {
                $error = $labels[$userType] . ' account not found with this email.';
                $showOtpForm = false;
            }
        }

        if ($action === 'verify_otp') {
            $otp = mysqli_real_escape_string($conn, trim($_POST['otp'] ?? ''));

            if (!preg_match('/^[0-9]{6}$/', $otp)) {
                $error = 'Please enter a valid 6-digit OTP.';
            } else {
                $otpQuery = mysqli_query($conn, "SELECT * FROM password_resets WHERE email='$email' AND user_type='$userType' AND token='$otp' ORDER BY id DESC LIMIT 1");

                if ($otpQuery && mysqli_num_rows($otpQuery) === 1) {
                    $resetRow = mysqli_fetch_assoc($otpQuery);
                    $resetId = (int) ($resetRow['id'] ?? 0);
                    $activeOtpQuery = mysqli_query($conn, "SELECT id FROM password_resets WHERE id=$resetId AND expires_at >= NOW() LIMIT 1");

                    if (!$activeOtpQuery || mysqli_num_rows($activeOtpQuery) !== 1) {
                        mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email' AND user_type='$userType'");
                        $error = 'This OTP has expired. Please request a new one.';
                    } else {
                        mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email' AND user_type='$userType'");
                        $_SESSION['password_reset_verified'] = [
                            'email' => $email,
                            'user_type' => $userType
                        ];

                        header('Location: reset_password.php');
                        exit;
                    }
                } else {
                    $error = 'Invalid OTP or email address.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(102, 51, 153, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(51, 102, 153, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3),
                        0 0 40px rgba(51, 102, 153, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: slideUp 0.6s ease-out;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.4),
                        0 0 60px rgba(51, 102, 153, 0.25);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h3 {
            color: #2c5364;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
        }

        .text-muted {
            color: #7a8a99 !important;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Alert Styling */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            font-weight: 500;
            animation: alertSlide 0.4s ease-out;
        }

        @keyframes alertSlide {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #fff5f5, #ffe0e0);
            color: #c53030;
            border-left: 4px solid #c53030;
        }

        .alert-success {
            background: linear-gradient(135deg, #f0fdf4, #dffcf0);
            color: #22863a;
            border-left: 4px solid #22863a;
        }

        /* Form Label Styling */
        .form-label {
            font-weight: 600;
            color: #2c5364;
            margin-bottom: 8px;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        /* Form Control Styling */
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-control:focus {
            border-color: #2c5364;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(44, 83, 100, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #a0a0a0;
            font-size: 14px;
        }

        /* OTP Input Specific */
        input[name="otp"] {
            letter-spacing: 8px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            font-family: 'Courier New', monospace;
            tracking: 0.5em;
        }

        input[name="otp"]::placeholder {
            letter-spacing: 2px;
        }

        /* Button Styling */
        .btn {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2c5364, #203a43);
            color: white;
            box-shadow: 0 8px 20px rgba(44, 83, 100, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(44, 83, 100, 0.4);
            background: linear-gradient(135deg, #203a43, #0f2027);
            color: white;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-success {
            background: linear-gradient(135deg, #22863a, #1c6e2e);
            color: white;
            box-shadow: 0 8px 20px rgba(34, 134, 58, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(34, 134, 58, 0.4);
            background: linear-gradient(135deg, #1c6e2e, #155724);
            color: white;
        }

        .btn-success:active {
            transform: translateY(0);
        }

        /* HR Styling */
        hr {
            border: none;
            height: 2px;
            background: linear-gradient(90deg, transparent, #ddd, transparent);
            margin: 25px 0;
        }

        /* Link Styling */
        a {
            color: #2c5364;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #2c5364;
            transition: width 0.3s ease;
        }

        a:hover {
            color: #0f2027;
        }

        a:hover::after {
            width: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card {
                margin: 20px;
                border-radius: 16px;
            }

            h3 {
                font-size: 22px;
            }

            .btn {
                padding: 11px 20px;
                font-size: 14px;
            }

            .form-control {
                padding: 10px 15px;
                font-size: 14px;
            }

            input[name="otp"] {
                letter-spacing: 6px;
                font-size: 16px;
            }
        }

        /* Loading state */
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Focus visible for accessibility */
        .btn:focus-visible {
            outline: 2px solid #2c5364;
            outline-offset: 2px;
        }

        .form-control:focus-visible {
            outline: none;
        }

        /* OTP Card Container Styling */
        .otp-card-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3),
                        0 0 40px rgba(51, 102, 153, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
            margin-top: 20px;
            animation: slideUp 0.6s ease-out 0.2s both;
        }

        .otp-card-container h4 {
            color: #2c5364;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 18px;
            letter-spacing: 0.5px;
            text-align: center;
        }

        .otp-card-container .form-label {
            color: #2c5364;
            font-weight: 600;
            margin-bottom: 12px;
            display: block;
            text-align: center;
        }

        .otp-card-container .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px 18px;
            font-size: 18px;
            letter-spacing: 8px;
            text-align: center;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .otp-card-container .form-control:focus {
            border-color: #22863a;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(34, 134, 58, 0.1);
        }

        .otp-info-text {
            text-align: center;
            color: #7a8a99;
            font-size: 13px;
            margin-bottom: 20px;
            font-style: italic;
        }

        .otp-timer {
            text-align: center;
            color: #ff6b6b;
            font-size: 13px;
            font-weight: 600;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 shadow border-0">
                <h3 class="text-center mb-3">Forgot Password - <?= htmlspecialchars($labels[$userType]) ?></h3>
                <p class="text-center text-muted">Request an OTP, verify it, and then set a new password.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <form method="POST" class="mb-3">
                    <input type="hidden" name="action" value="send_otp">
                    <input type="hidden" name="user_type" value="<?= htmlspecialchars($userType) ?>">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($pendingEmail) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send OTP</button>
                </form>

                <?php if ($showOtpForm): ?>
                    <div class="otp-card-container">
                        <h4>Verify OTP</h4>
                        <p class="otp-info-text">Enter the 6-digit OTP sent to your email address</p>
                        <form method="POST">
                            <input type="hidden" name="action" value="verify_otp">
                            <input type="hidden" name="user_type" value="<?= htmlspecialchars($userType) ?>">
                            <input type="hidden" name="email" value="<?= htmlspecialchars($pendingEmail) ?>">
                            <div class="mb-3">
                                <input type="text" name="otp" class="form-control" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Verify OTP</button>
                        </form>
                        <p class="otp-timer">⏱️ Valid for 10 minutes</p>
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