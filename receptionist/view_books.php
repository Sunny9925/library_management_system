<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: receptionist_login.php");
    exit();
}

include("../config/db.php");

/* ===== DELETE BOOK LOGIC ===== */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Check if book exists before deleting
    $checkBook = mysqli_query($conn, "SELECT * FROM books WHERE book_id='$delete_id'");
    if (mysqli_num_rows($checkBook) > 0) {
        // Delete the book
        mysqli_query($conn, "DELETE FROM books WHERE book_id='$delete_id'");
        header("Location: view_books.php?deleted=1");
        exit();
    }
}

/* ===== SEARCH LOGIC ===== */
$search = "";
$where = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE 
        book_title LIKE '%$search%' OR 
        author LIKE '%$search%' OR 
        isbn LIKE '%$search%' OR 
        category LIKE '%$search%'";
}

/* ===== FETCH BOOKS ===== */
$query = "SELECT * FROM books $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Books | Library Management System</title>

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
    <h4>📚 Library Receptionist</h4>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_book.php">➕ Add Book</a>
    <a href="view_books.php" class="active">📖 View Books</a>
    <a href="issue_book.php">📤 Issue Book</a>
    <a href="return_book.php">📥 Return Book</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card p-4">
        <?php if(isset($_GET['deleted'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            📘 Book deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">View Books</h4>

            <form method="GET" class="d-flex">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control me-2" 
                    placeholder="Search book..."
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
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>ISBN</th>
                        <th>Total</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                if (mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) {

                        $status = ($row['available_copies'] > 0)
                            ? "<span class='badge bg-success'>Available</span>"
                            : "<span class='badge bg-danger'>Out of Stock</span>";
                ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['book_title']); ?></td>
                        <td><?= htmlspecialchars($row['author']); ?></td>
                        <td><?= htmlspecialchars($row['category']); ?></td>
                        <td><?= htmlspecialchars($row['isbn']); ?></td>
                        <td><?= $row['total_copies']; ?></td>
                        <td><?= $row['available_copies']; ?></td>
                        <td><?= $status; ?></td>
                        <td>
                            <a href="view_books.php?delete_id=<?= $row['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this book?');">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            No books found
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
