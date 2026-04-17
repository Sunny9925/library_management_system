<?php
session_start();
include "../config/db.php";

// Receptionist protection
if (!isset($_SESSION['admin'])) {
    header("Location: receptionist_login.php");
    exit();
}

$msg = "";

// Return Book Logic
if (isset($_POST['return_book'])) {
    $issue_id = $_POST['issue_id'];
    $return_date = $_POST['return_date'];

    // Get the issued book info
    $issueCheck = mysqli_query($conn, "SELECT book_id FROM issued_books WHERE issue_id='$issue_id' AND status='issued'");
    $issue = mysqli_fetch_assoc($issueCheck);

    if ($issue) {
        $book_id = $issue['book_id'];

        // Update issued_books
        mysqli_query($conn, "UPDATE issued_books 
                             SET status='returned', return_date='$return_date' 
                             WHERE issue_id='$issue_id'");

        // Update books table
        mysqli_query($conn, "UPDATE books 
                             SET available_copies = available_copies + 1 
                             WHERE book_id='$book_id'");

        $msg = "<div class='alert alert-success'>✅ Book returned successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Invalid or already returned book!</div>";
    }
}

// Fetch all issued books (status = 'issued')
$issued_books = mysqli_query($conn, "
    SELECT ib.issue_id, b.book_title, s.student_name, ib.issue_date
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.book_id
    JOIN students s ON ib.student_id = s.student_id
    WHERE ib.status='issued'
    ORDER BY ib.issue_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Book | Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>📥 Return Book</h4>
                </div>
                <div class="card-body">

                    <?= $msg; ?>

                    <form method="POST">

                        <!-- Select Issued Book -->
                        <div class="mb-3">
                            <label class="form-label">Select Issued Book</label>
                            <select name="issue_id" class="form-select" required>
                                <option value="">-- Select Book --</option>
                                <?php while ($row = mysqli_fetch_assoc($issued_books)) : ?>
                                    <option value="<?= $row['issue_id'] ?>">
                                        <?= $row['book_title'] ?> — <?= $row['student_name'] ?> (Issued: <?= $row['issue_date'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Return Date -->
                        <div class="mb-3">
                            <label class="form-label">Return Date</label>
                            <input type="date" name="return_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="return_book" class="btn btn-primary">Return Book</button>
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
