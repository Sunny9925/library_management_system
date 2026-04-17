<?php
session_start();
include "config/db.php";

// Student protection
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$msg = "";

// Return book logic
if (isset($_POST['return_book'])) {
    $issue_id = $_POST['issue_id'];
    $return_date = date('Y-m-d');

    // Get issued book record
    $issue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM issued_books WHERE issue_id='$issue_id' AND student_id='$student_id' AND status='Issued'"));

    if ($issue) {
        $book_id = $issue['book_id'];

        // Update issued_books
        mysqli_query($conn, "UPDATE issued_books SET status='Returned', return_date='$return_date' WHERE issue_id='$issue_id'");

        // Update book stock
        mysqli_query($conn, "UPDATE books SET available_copies = available_copies + 1 WHERE id='$book_id'");

        $msg = "<div class='alert alert-success'>✅ Book returned successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Invalid request or book already returned!</div>";
    }
}

// Fetch issued books
$issued_books = mysqli_query($conn, "
    SELECT ib.issue_id, b.title, ib.issue_date, ib.return_date, ib.status
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.id
    WHERE ib.student_id='$student_id'
    ORDER BY ib.issue_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Return Books | Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Return Issued Books</h3>
    <?= $msg; ?>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Book Title</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $i = 1;
        while($row = mysqli_fetch_assoc($issued_books)){
            echo "<tr>
                <td>{$i}</td>
                <td>{$row['title']}</td>
                <td>{$row['issue_date']}</td>
                <td>{$row['return_date']}</td>
                <td>{$row['status']}</td>
                <td>";
            if($row['status'] == 'Issued'){
                echo "<form method='POST' style='display:inline;'>
                        <input type='hidden' name='issue_id' value='{$row['issue_id']}'>
                        <button type='submit' name='return_book' class='btn btn-sm btn-success'>Return</button>
                      </form>";
            } else {
                echo "-";
            }
            echo "</td></tr>";
            $i++;
        }

        if(mysqli_num_rows($issued_books) == 0){
            echo "<tr><td colspan='6' class='text-center'>No books issued</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="student_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    <a href="student_logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>
