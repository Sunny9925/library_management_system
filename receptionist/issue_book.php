<?php
session_start();
include "../config/db.php";

// Receptionist protection
if (!isset($_SESSION['admin'])) {
    header("Location: receptionist_login.php");
    exit();
}

$msg = "";

// Issue Book Logic
if (isset($_POST['issue_book'])) {

    $book_id = $_POST['book_id'];
    $student_id = $_POST['student_id'];
    $issue_date = $_POST['issue_date']; // From form

    // Validate date format
    $issue_date = date('Y-m-d', strtotime($issue_date));

    // Check book stock
    $bookCheck = mysqli_query($conn, "SELECT available_copies FROM books WHERE book_id='$book_id'");
    $book = mysqli_fetch_assoc($bookCheck);

    if ($book && $book['available_copies'] > 0) {

        // Insert issue record
        mysqli_query($conn, "INSERT INTO issued_books (book_id, student_id, issue_date, status)
                             VALUES ('$book_id', '$student_id', '$issue_date', 'Issued')");

        // Update stock
        mysqli_query($conn, "UPDATE books SET available_copies = available_copies - 1 WHERE book_id='$book_id'");

        $msg = "<div class='alert alert-success'>📘 Book issued successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Book out of stock!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issue Book | Library Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        .card { border-radius: 15px; }
        .card-header { background: #0f2027; color: #fff; font-weight: 600; }
        .btn-primary { background: #203a43; border: none; }
        .btn-primary:hover { background: #2c5364; }
        footer { margin-top: 30px; text-align: center; font-size: 14px; color: #555; }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>📚 Issue Book</h4>
                </div>
                <div class="card-body">

                    <?= $msg; ?>

                    <form method="POST">

                        <!-- Select Student -->
                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Select Student --</option>
                                <?php
                                $students = mysqli_query($conn, "SELECT * FROM students ORDER BY student_name ASC");
                                while ($row = mysqli_fetch_assoc($students)) {
                                    echo "<option value='{$row['student_id']}'>{$row['student_name']} ({$row['roll_no']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Select Book -->
                        <div class="mb-3">
                            <label class="form-label">Select Book</label>
                            <select name="book_id" class="form-select" required>
                                <option value="">-- Select Book --</option>
                                <?php
                                $books = mysqli_query($conn, "SELECT * FROM books WHERE available_copies > 0 ORDER BY book_title ASC");
                                while ($row = mysqli_fetch_assoc($books)) {
                                    echo "<option value='{$row['book_id']}'>{$row['book_title']} (Stock: {$row['available_copies']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Issue Date -->
                        <div class="mb-3">
                            <label class="form-label">Issue Date</label>
                            <input type="date" name="issue_date" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="issue_book" class="btn btn-primary">Issue Book</button>
                        </div>

                    </form>

                </div>
                <div class="card-footer text-center">
                    <a href="dashboard.php" class="btn btn-secondary btn-sm">⬅ Back to Dashboard</a>
                </div>
            </div>

        </div>
    </div>

</div>

<footer>
    © 2026 CIMAGE College, Patna | Library Management System | Developed by <b>Sunny Kumar</b>
</footer>

</body>
</html>
