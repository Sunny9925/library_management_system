<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

/* ===== DASHBOARD COUNTS ===== */

// Total Book Titles
$books = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM books")
)['total'] ?? 0;

// Total Students
$students = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'] ?? 0;

// Total Receptionists
$receptionists = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM admins")
)['total'] ?? 0;

// Issued Books (status = 'Issued')
$issued = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books WHERE status='Issued'")
)['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Library Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }
        /* SIDEBAR */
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
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        /* MAIN CONTENT */
        .content {
            margin-left: 240px;
            padding: 25px;
        }
        .topbar {
            background: #fff;
            padding: 18px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 18px;
            transition: 0.3s;
            background: #fff;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(0,0,0,0.15);
        }
        .card h3 {
            font-weight: 600;
            color: #0f2027;
        }
        .card p {
            margin: 0;
            opacity: 0.8;
            font-weight: 500;
        }
        .row.g-4 {
            margin-top: 15px;
        }
        .welcome-text {
            font-weight: 500;
            color: #555;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>👨‍💼 Super Admin</h4>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="manage_receptionists.php">👥 Manage Receptionists</a>
    <a href="manage_students.php">👨‍🎓 Manage Students</a>
    <a href="manage_books.php">📚 Manage Books</a>
    <a href="view_reports.php">📊 View Reports</a>
    <a href="system_settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">
    <!-- TOP BAR -->
    <div class="topbar">
        <div>
            <h5 class="mb-0">Admin Dashboard</h5>
            <small class="text-muted">Library Management System</small>
        </div>
        <div class="text-end welcome-text">
            Welcome, <b><?= htmlspecialchars($_SESSION['super_admin']); ?></b><br>
            <small class="text-muted"><?= date("d M Y"); ?></small>
        </div>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="row g-4">
        <div class="col-md-3">
            <a href="manage_books.php" class="text-decoration-none">
                <div class="card text-center p-4">
                    <h3><?= $books ?></h3>
                    <p>Total Books</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="manage_students.php" class="text-decoration-none">
                <div class="card text-center p-4">
                    <h3><?= $students ?></h3>
                    <p>Total Students</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="manage_receptionists.php" class="text-decoration-none">
                <div class="card text-center p-4">
                    <h3><?= $receptionists ?></h3>
                    <p>Total Receptionists</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <div class="card text-center p-4">
                <h3><?= $issued ?></h3>
                <p>Books Issued</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
