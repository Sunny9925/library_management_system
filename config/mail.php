<?php
// Gmail SMTP configuration for OTP delivery.

if (!defined('MAIL_HOST')) {
    define('MAIL_HOST', 'smtp.gmail.com');
}

if (!defined('MAIL_PORT')) {
    define('MAIL_PORT', 587); // 587 = TLS, 465 = SSL
}

if (!defined('MAIL_ENCRYPTION')) {
    define('MAIL_ENCRYPTION', 'tls');
}

if (!defined('MAIL_USERNAME')) {
    define('MAIL_USERNAME', 'sunny.bscitstudent23.9925@cimage.in');
}

if (!defined('MAIL_PASSWORD')) {
    define('MAIL_PASSWORD', 'nlvk qyyi tdmu rblz');
}

if (!defined('MAIL_FROM_EMAIL')) {
    define('MAIL_FROM_EMAIL', MAIL_USERNAME);
}

if (!defined('MAIL_FROM_NAME')) {
    define('MAIL_FROM_NAME', 'Library LMS');
}

function normalizedMailUsername()
{
    return trim((string) MAIL_USERNAME);
}

function normalizedMailPassword()
{
    return preg_replace('/\s+/', '', (string) MAIL_PASSWORD);
}

function isGmailSmtpConfigured()
{
    $username = normalizedMailUsername();
    $password = normalizedMailPassword();

    return filter_var($username, FILTER_VALIDATE_EMAIL)
        && strcasecmp($username, 'your_email@gmail.com') !== 0
        && !empty($password)
        && strcasecmp($password, 'your_16_character_app_password') !== 0
        && strlen($password) >= 16;
}

function loadMailerLibrary()
{
    if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        require_once __DIR__ . '/../PHP Mailer/src/Exception.php';
        require_once __DIR__ . '/../PHP Mailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHP Mailer/src/SMTP.php';
    }
}

function sendGmailSmtpMail($toEmail, $subject, $body)
{
    $username = normalizedMailUsername();
    $password = normalizedMailPassword();

    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid recipient email address.'];
    }

    if (!isGmailSmtpConfigured()) {
        return ['success' => false, 'error' => 'Gmail SMTP is not configured. Update config/mail.php with your Gmail address and 16-character App Password.'];
    }

    loadMailerLibrary();

    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->Port = (int) MAIL_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 30;
        $mail->SMTPAutoTLS = true;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        if ((int) MAIL_PORT === 465 || strtolower((string) MAIL_ENCRYPTION) === 'ssl') {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        }

        $fromEmail = filter_var(MAIL_FROM_EMAIL, FILTER_VALIDATE_EMAIL) ? MAIL_FROM_EMAIL : $username;

        $mail->setFrom($fromEmail, MAIL_FROM_NAME);
        $mail->addAddress($toEmail);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return ['success' => true];
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        $errorMessage = trim($e->getMessage());
        if ($errorMessage === '' && isset($mail)) {
            $errorMessage = trim((string) $mail->ErrorInfo);
        }

        return ['success' => false, 'error' => $errorMessage !== '' ? $errorMessage : 'Unable to send OTP email.'];
    } catch (\Throwable $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}
?>