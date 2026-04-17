<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

/* ===== FILTER LOGIC ===== */
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

/* ===== FETCH REPORTS ===== */
// Total Books
$books_filter = [];
if ($category) {
    $books_filter[] = "category LIKE '%$category%'";
}
$books_where = $books_filter ? 'WHERE '.implode(' AND ', $books_filter) : '';
$total_books = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM books $books_where")
)['total'] ?? 0;

// Total Students
$students_filter = [];
if ($category) {
    $students_filter[] = "course LIKE '%$category%'";
}
$students_where = $students_filter ? 'WHERE '.implode(' AND ', $students_filter) : '';
$total_students = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students $students_where")
)['total'] ?? 0;

// Total Receptionists
$total_receptionists = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM admins")
)['total'] ?? 0;

// Issued/Returned query filters
$issued_where = "WHERE ib.status='Issued'";
$returned_where = "WHERE ib.status='returned'";

if ($start_date && $end_date) {
    $issued_where .= " AND ib.issue_date BETWEEN '$start_date' AND '$end_date'";
    $returned_where .= " AND ib.return_date BETWEEN '$start_date' AND '$end_date'";
} elseif ($start_date) {
    $issued_where .= " AND ib.issue_date >= '$start_date'";
    $returned_where .= " AND ib.return_date >= '$start_date'";
} elseif ($end_date) {
    $issued_where .= " AND ib.issue_date <= '$end_date'";
    $returned_where .= " AND ib.return_date <= '$end_date'";
}

$category_filter = '';
if ($category) {
    $category_filter = " AND (b.category LIKE '%$category%' OR s.course LIKE '%$category%')";
}

if ($status === 'issued') {
    $total_issued = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books ib JOIN books b ON ib.book_id=b.book_id JOIN students s ON ib.student_id=s.student_id $issued_where $category_filter")
    )['total'] ?? 0;
    $total_returned = 0;
} elseif ($status === 'returned') {
    $total_issued = 0;
    $total_returned = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books ib JOIN books b ON ib.book_id=b.book_id JOIN students s ON ib.student_id=s.student_id $returned_where $category_filter")
    )['total'] ?? 0;
} else {
    $total_issued = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books ib JOIN books b ON ib.book_id=b.book_id JOIN students s ON ib.student_id=s.student_id $issued_where $category_filter")
    )['total'] ?? 0;
    $total_returned = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM issued_books ib JOIN books b ON ib.book_id=b.book_id JOIN students s ON ib.student_id=s.student_id $returned_where $category_filter")
    )['total'] ?? 0;
}

// Books Out of Stock
$out_of_stock_where = [];
$out_of_stock_where[] = 'available_copies=0';
if ($category) {
    $out_of_stock_where[] = "category LIKE '%$category%'";
}
$out_of_stock_where = 'WHERE '.implode(' AND ', $out_of_stock_where);
$out_of_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM books $out_of_stock_where")
)['total'] ?? 0;

// Available Copies
$available = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(available_copies) AS total FROM books $books_where")
)['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reports | Library Management System</title>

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

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 18px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            margin: 10px 0;
        }

        .stat-card p {
            margin: 0;
            opacity: 0.9;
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
    <a href="view_reports.php" class="active">📊 View Reports</a>
    <a href="system_settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">📊 Library Management Reports</h3>
        <a href="download_report.php?<?= http_build_query($_GET) ?>" class="btn btn-success btn-lg">
            📄 Download PDF Report
        </a>
    </div>

    <!-- FILTERS -->
    <div class="card p-4 mb-4">
        <h5 class="mb-3">🔍 Filter Reports</h5>
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Category/Course</label>
                <input type="text" name="category" class="form-control" placeholder="e.g., BCA, MCA, Programming" value="<?= htmlspecialchars($category); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="issued" <?= $status == 'issued' ? 'selected' : ''; ?>>Issued</option>
                    <option value="returned" <?= $status == 'returned' ? 'selected' : ''; ?>>Returned</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">🔍 Apply Filters</button>
                <a href="view_reports.php" class="btn btn-secondary">🔄 Clear Filters</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card">
                <p>📚 Total Books</p>
                <h3><?= $total_books ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <p>👥 Total Students</p>
                <h3><?= $total_students ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <p>👨‍💼 Receptionists</p>
                <h3><?= $total_receptionists ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <p>📤 Books Issued</p>
                <h3><?= $total_issued ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <p>📥 Books Returned</p>
                <h3><?= $total_returned ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                <p>⚠️ Out of Stock</p>
                <h3><?= $out_of_stock ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
                <p>Available Copies</p>
                <h3><?= $available ?></h3>
            </div>
        </div>
    </div>

</div>

</body>
</html>
