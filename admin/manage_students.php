<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

/* ===== DELETE STUDENT LOGIC ===== */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    // Delete the student
    mysqli_query($conn, "DELETE FROM students WHERE student_id='$delete_id'");
    header("Location: manage_students.php?deleted=1");
    exit();
}

/* ===== EDIT STUDENT LOGIC ===== */
if (isset($_POST['edit_student'])) {
    $student_id = (int)$_POST['student_id'];
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Update student
    mysqli_query($conn, "UPDATE students SET
        student_name='$student_name',
        roll_no='$roll_no',
        course='$course',
        email='$email',
        phone='$phone'
        WHERE student_id='$student_id'");

    header("Location: manage_students.php?updated=1");
    exit();
}

/* ===== SEARCH LOGIC ===== */
$search = "";
$where = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE
        student_name LIKE '%$search%' OR
        roll_no LIKE '%$search%' OR
        email LIKE '%$search%' OR
        course LIKE '%$search%'";
}

/* ===== FETCH STUDENTS ===== */
$query = "SELECT * FROM students $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students | Library Management System</title>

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
    <a href="manage_receptionists.php">👥 Manage Receptionists</a>
    <a href="manage_students.php" class="active">👨‍🎓 Manage Students</a>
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
            👨‍🎓 Student deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <?php if(isset($_GET['updated'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            👨‍🎓 Student updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">👨‍🎓 Manage Students</h4>

            <form method="GET" class="d-flex">
                <input
                    type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Search students..."
                    value="<?= htmlspecialchars($search); ?>"
                >
                <button class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Course</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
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
                        <td><?= htmlspecialchars($row['student_name']); ?></td>
                        <td><?= htmlspecialchars($row['roll_no']); ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['course']); ?></span></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['student_id']; ?>">✏️ Edit</button>
                            <a href="manage_students.php?delete_id=<?= $row['student_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">🗑️ Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $row['student_id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Student</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="student_id" value="<?= $row['student_id']; ?>">
                                        <div class="mb-3">
                                            <label>Full Name</label>
                                            <input type="text" name="student_name" class="form-control" value="<?= htmlspecialchars($row['student_name']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Roll No</label>
                                            <input type="text" name="roll_no" class="form-control" value="<?= htmlspecialchars($row['roll_no']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Course</label>
                                            <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($row['course']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Phone</label>
                                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_student" class="btn btn-primary">Update Student</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No students found
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
