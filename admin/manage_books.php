<?php
session_start();

// Admin authentication
if (!isset($_SESSION['super_admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../config/db.php");

/* ===== EDIT BOOK LOGIC ===== */
if (isset($_POST['edit_book'])) {
    $book_id = (int)$_POST['book_id'];
    $book_title = mysqli_real_escape_string($conn, $_POST['book_title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $total_copies = (int)$_POST['total_copies'];

    // Update book
    mysqli_query($conn, "UPDATE books SET
        book_title='$book_title',
        author='$author',
        publisher='$publisher',
        category='$category',
        isbn='$isbn',
        total_copies='$total_copies',
        available_copies='$total_copies'
        WHERE book_id='$book_id'");

    header("Location: manage_books.php?updated=1");
    exit();
}
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    // Check if book exists before deleting
    $checkBook = mysqli_query($conn, "SELECT * FROM books WHERE book_id='$delete_id'");
    if (mysqli_num_rows($checkBook) > 0) {
        // Delete the book
        mysqli_query($conn, "DELETE FROM books WHERE book_id='$delete_id'");
        header("Location: manage_books.php?deleted=1");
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
        category LIKE '%$search%' OR
        publisher LIKE '%$search%'";
}

/* ===== FETCH BOOKS ===== */
$query = "SELECT * FROM books $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Books | Library Management System</title>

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
    <a href="manage_students.php">👨‍🎓 Manage Students</a>
    <a href="manage_books.php" class="active">📚 Manage Books</a>
    <a href="view_reports.php">📊 View Reports</a>
    <a href="system_settings.php">⚙️ Settings</a>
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

        <?php if(isset($_GET['updated'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            📘 Book updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">📚 Manage Books</h4>

            <div class="d-flex gap-2">
                <a href="../receptionist/add_book.php" class="btn btn-success">➕ Add New Book</a>
                <form method="GET" class="d-flex">
                    <input
                        type="text"
                        name="search"
                        class="form-control me-2"
                        placeholder="Search books..."
                        value="<?= htmlspecialchars($search); ?>"
                    >
                    <button class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Publisher</th>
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
                        <td><?= htmlspecialchars($row['publisher'] ?? 'N/A'); ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['category'] ?? 'N/A'); ?></span></td>
                        <td><code><?= htmlspecialchars($row['isbn']); ?></code></td>
                        <td><span class="badge bg-primary"><?= $row['total_copies']; ?></span></td>
                        <td><span class="badge bg-warning text-dark"><?= $row['available_copies']; ?></span></td>
                        <td><?= $status; ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['book_id']; ?>">✏️ Edit</button>
                            <a href="manage_books.php?delete_id=<?= $row['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this book?\n\nTitle: <?= htmlspecialchars($row['book_title']); ?>\nAuthor: <?= htmlspecialchars($row['author']); ?>\n\nThis action cannot be undone!');">🗑️ Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $row['book_id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Book</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="book_id" value="<?= $row['book_id']; ?>">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Book Title</label>
                                                <input type="text" name="book_title" class="form-control" value="<?= htmlspecialchars($row['book_title']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Author</label>
                                                <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($row['author']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Publisher</label>
                                                <input type="text" name="publisher" class="form-control" value="<?= htmlspecialchars($row['publisher'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label>Category</label>
                                                <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($row['category'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label>ISBN</label>
                                                <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($row['isbn']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Total Copies</label>
                                                <input type="number" name="total_copies" class="form-control" value="<?= $row['total_copies']; ?>" required min="1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_book" class="btn btn-primary">Update Book</button>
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
                        <td colspan="10" class="text-center text-muted">
                            No books found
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
