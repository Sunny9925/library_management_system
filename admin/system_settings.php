<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

$msg = "";

// Update system settings
if (isset($_POST['update_settings'])) {
    $app_name = $_POST['app_name'];
    $app_email = $_POST['app_email'];
    $max_issue_days = $_POST['max_issue_days'];
    
    // In a real system, you would store these in a settings table
    // For now, we'll just show a success message
    $msg = "<div class='alert alert-success'>✅ Settings updated successfully!</div>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Settings | Library Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }

        .sidebar {
            height: 100vh;
            width: 240px;
            position: fixed;
            background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
            color: #fff;
        }

        .sidebar h4 {
            padding: 20px;
            text-align: center;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #ddd;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card {
            border-radius: 18px;
            border: none;
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>👨‍💼 Super Admin</h4>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_receptionists.php">👥 Manage Receptionists</a>
    <a href="manage_students.php">👨‍🎓 Manage Students</a>
    <a href="manage_books.php">📚 Manage Books</a>
    <a href="view_reports.php">📊 View Reports</a>
    <a href="system_settings.php" class="active">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card p-4">
        <h4 class="mb-3">⚙️ System Settings</h4>

        <?= $msg; ?>

        <form method="POST">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Application Name</label>
                    <input type="text" name="app_name" class="form-control" value="Library Management System" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Application Email</label>
                    <input type="email" name="app_email" class="form-control" value="info@library.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Max Issue Days</label>
                    <input type="number" name="max_issue_days" class="form-control" value="14" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Late Fine Per Day (₹)</label>
                    <input type="number" name="late_fine" class="form-control" value="10" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="update_settings" class="btn btn-primary px-4">
                    Save Settings
                </button>
            </div>

        </form>

        <hr class="my-4">

        <div>
            <h5>📋 System Information</h5>
            <table class="table table-sm">
                <tr>
                    <td><strong>PHP Version:</strong></td>
                    <td><?= phpversion(); ?></td>
                </tr>
                <tr>
                    <td><strong>Server:</strong></td>
                    <td><?= $_SERVER['SERVER_SOFTWARE']; ?></td>
                </tr>
                <tr>
                    <td><strong>Current Date:</strong></td>
                    <td><?= date("d M Y H:i:s"); ?></td>
                </tr>
            </table>
        </div>
    </div>

</div>

</body>
</html>
