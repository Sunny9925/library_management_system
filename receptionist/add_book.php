<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: receptionist_login.php");
    exit();
}

include("../config/db.php");

$msg = "";

/* ===== ADD BOOK LOGIC ===== */
if (isset($_POST['add_book'])) {

    $title = mysqli_real_escape_string($conn, $_POST['book_title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $copies = (int) $_POST['total_copies'];

    if ($copies <= 0) {
        $msg = "<div class='alert alert-danger'>Total copies must be greater than 0</div>";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM books WHERE isbn='$isbn'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "<div class='alert alert-warning'>Book with this ISBN already exists</div>";
        } else {

            $query = "INSERT INTO books 
                (book_title, author, publisher, category, isbn, total_copies, available_copies) 
                VALUES 
                ('$title', '$author', '$publisher', '$category', '$isbn', $copies, $copies)";

            if (mysqli_query($conn, $query)) {
                $msg = "<div class='alert alert-success'>Book added successfully</div>";
            } else {
                $msg = "<div class='alert alert-danger'>Error adding book</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book | Library Management System</title>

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
    <h4>📚 Library Receptionist</h4>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_book.php" class="active">➕ Add Book</a>
    <a href="view_books.php">📖 View Books</a>
    <a href="issue_book.php">📤 Issue Book</a>
    <a href="return_book.php">📥 Return Book</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card p-4">
        <h4 class="mb-3">Add New Book</h4>

        <?= $msg; ?>

        <form method="POST">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Book Title</label>
                    <input type="text" name="book_title" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Total Copies</label>
                    <input type="number" name="total_copies" class="form-control" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="add_book" class="btn btn-primary px-4">
                    Add Book
                </button>
            </div>

        </form>
    </div>

</div>

</body>
</html>
