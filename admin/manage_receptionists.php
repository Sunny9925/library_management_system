<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

/* ===== DELETE RECEPTIONIST LOGIC ===== */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Delete the receptionist
    mysqli_query($conn, "DELETE FROM admins WHERE admin_id='$delete_id'");
    header("Location: manage_receptionists.php?deleted=1");
    exit();
}

/* ===== FETCH RECEPTIONISTS ===== */
$query = "SELECT * FROM admins ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Receptionists | Library Management System</title>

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

        .badge {
            font-size: 0.85rem;
            padding: 6px 10px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>👨‍💼 Super Admin</h4>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_receptionists.php" class="active">👥 Manage Receptionists</a>
    <a href="manage_students.php">👨‍🎓 Manage Students</a>
    <a href="manage_books.php">📚 Manage Books</a>
    <a href="view_reports.php">📊 View Reports</a>
    <a href="system_settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card p-4">
        <?php if(isset($_GET['deleted'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            👥 Receptionist deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">👥 Manage Receptionists</h4>
            <a href="../receptionist/receptionist_login.php" class="btn btn-primary">➕ Add New Receptionist</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                if (mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <a href="manage_receptionists.php?delete_id=<?= $row['admin_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this receptionist?');">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No receptionists found
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
