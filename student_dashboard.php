<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$msg = "";

// Handle Return Book action
if(isset($_GET['return_id'])){
    $issue_id = intval($_GET['return_id']);

    // Fetch book_id for this issued book
    $bookResult = mysqli_query($conn, "SELECT book_id FROM issued_books WHERE issue_id='$issue_id' AND student_id='$student_id' AND status='Issued'");
    if($bookResult && mysqli_num_rows($bookResult) > 0){
        $book = mysqli_fetch_assoc($bookResult);
        $book_id = $book['book_id'];

        // Update issued_books
        mysqli_query($conn, "UPDATE issued_books SET status='Returned', return_date=NOW() WHERE issue_id='$issue_id'");

        // Update books stock
        mysqli_query($conn, "UPDATE books SET available_copies = available_copies + 1 WHERE book_id='$book_id'");

        $msg = "<div class='alert alert-success'>✅ Book returned successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Invalid action!</div>";
    }
}

// Fetch student info
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE student_id='$student_id'"));

// Fetch issued books
$issued_books = mysqli_query($conn, "
    SELECT ib.issue_id, b.book_title, ib.issue_date, ib.return_date, ib.status 
    FROM issued_books ib
    JOIN books b ON ib.book_id = b.book_id
    WHERE ib.student_id='$student_id'
    ORDER BY ib.issue_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
.container { margin-top: 30px; }
h3 { color: #0f2027; }
.table th, .table td { vertical-align: middle; }
</style>
</head>
<body>
<div class="container">
    <h3>Welcome, <?= htmlspecialchars($student['student_name']); ?></h3>
    <p><b>Roll No:</b> <?= htmlspecialchars($student['roll_no']); ?> | <b>Course:</b> <?= htmlspecialchars($student['course']); ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($student['email']); ?> | <b>Phone:</b> <?= htmlspecialchars($student['phone']); ?></p>

    <?= $msg; ?>

    <h5 class="mt-4">Issued Books</h5>
    <table class="table table-bordered table-striped">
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
            if(mysqli_num_rows($issued_books) > 0){
                while($row = mysqli_fetch_assoc($issued_books)){
                    echo "<tr>
                        <td>{$i}</td>
                        <td>".htmlspecialchars($row['book_title'])."</td>
                        <td>{$row['issue_date']}</td>
                        <td>".(isset($row['return_date']) ? $row['return_date'] : '-')."</td>
                        <td>{$row['status']}</td>
                        <td>";
                    if($row['status'] == 'Issued'){
                        echo "<a href='student_dashboard.php?return_id={$row['issue_id']}' class='btn btn-sm btn-success'>Return Book</a>";
                    } else {
                        echo "-";
                    }
                    echo "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No books issued</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="student_logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>
