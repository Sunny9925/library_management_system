<?php
$conn = mysqli_connect("localhost", "root", "", "library_db");
if (!$conn) {
    die("Database connection failed");
}

// Auto-create the OTP reset table for existing installations that were imported before this feature was added.
$createPasswordResetsTable = "CREATE TABLE IF NOT EXISTS password_resets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    user_type ENUM('admin_user', 'admin', 'student') NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

mysqli_query($conn, $createPasswordResetsTable);
?>
