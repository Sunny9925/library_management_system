<?php
session_start();
include "config/db.php";


$msg = '';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
    if(mysqli_num_rows($query) == 1){
        $student = mysqli_fetch_assoc($query);
        if(password_verify($password, $student['password'])){
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['student_name'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $msg = "<div class='alert alert-danger'>Incorrect password!</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>Email not found!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h3 class="text-center">Student Login</h3>
            <?= $msg; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </div>
            </form>
            <p class="mt-2 text-center"><a href="forgot_password.php?user=student">Forgot Password?</a></p>
            <p class="mt-2 text-center">New Student? <a href="student_register.php">Register here</a></p>
        </div>
    </div>
</div>
</body>
</html>
