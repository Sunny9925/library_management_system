<?php
session_start();

/* If admin already logged in, redirect to dashboard */
if (isset($_SESSION['admin'])) {
    header("Location: admin/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System | CIMAGE College</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            color: #fff;
        }

        /* Navbar */
        .navbar {
            background: rgba(0,0,0,0.65);
            backdrop-filter: blur(8px);
        }

        .navbar-brand img {
            height: 42px;
            margin-right: 12px;
        }

        .college-name {
            font-size: 1.05rem;
            font-weight: 500;
        }

        /* Hero Section */
        .hero {
            padding: 90px 15px 70px;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 600;
        }

        .hero h5 {
            font-weight: 400;
            opacity: 0.9;
            margin-top: 10px;
        }

        .hero p {
            max-width: 750px;
            margin: 20px auto 0;
            font-size: 1.05rem;
            opacity: 0.85;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 20px;
            transition: all 0.35s ease;
            background: #ffffff;
            color: #0f2027;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .card h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 0.95rem;
            opacity: 0.85;
        }

        /* Admin Login Button */
        .admin-btn {
            border-radius: 30px;
            padding: 6px 22px;
            font-weight: 500;
            transition: 0.3s;
        }

        .admin-btn:hover {
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background: rgba(0,0,0,0.65);
            padding: 18px 10px;
            text-align: center;
            font-size: 14px;
            margin-top: 50px;
        }

        footer span {
            opacity: 0.85;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="assets/images/cimagepatna.png" alt="College Logo">
            <div class="college-name">
                CIMAGE College, Patna<br>
                <small>(Affiliated to Aryabhatta Knowledge University)</small>
            </div>
        </a>

        <div class="ms-auto d-flex gap-2">
            <a href="admin/admin_login.php" class="btn btn-outline-light admin-btn">
                👨‍💼 Admin Login
            </a>
            <a href="receptionist/receptionist_login.php" class="btn btn-outline-light admin-btn">
                🔐 Receptionist Login
            </a>
            <a href="student_login.php" class="btn btn-outline-light admin-btn">
                👨‍🎓 Student Login
            </a>
        </div>
    </div>
</nav>


<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Library Management System</h1>
        <h5>PHP & MySQL Based Web Application</h5>
        <p>
            A secure, efficient, and user-friendly Library Management System
            designed to manage books, students, and issue/return operations
            in an academic institution.
        </p>
    </div>
</section>

<!-- Features Section -->
<section class="container mb-5">
    <div class="row g-4 text-dark">
        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <h5>�‍💼 Admin Panel</h5>
                <p>Full system control with receptionist management, reports, and settings.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <h5>�📚 Book Management</h5>
                <p>Add, update, delete, and track book availability with a centralized system.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <h5>👨‍🎓 Student Management</h5>
                <p>Manage student records and monitor issued and returned books accurately.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <h5>🔐 Secure Receptionist Panel</h5>
                <p>Role-based authentication ensures system security and reliable data management.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <span>
        © 2026 CIMAGE College, Patna (Bihar – No. 1 Institute)<br>
        Library Management System<br>
        Developed by <b>Sunny Kumar</b> (BSc IT)
    </span>
</footer>

</body>
</html>
