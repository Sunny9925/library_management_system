<?php
session_start();
include "config/db.php";

$msg = '';

if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hashed password
    $created_at = date('Y-m-d H:i:s');

    // Check duplicate email or roll_no
    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' OR roll_no='$roll_no'");
    if(mysqli_num_rows($check) > 0){
        $msg = "<div class='alert alert-danger'>Email or Roll No already exists!</div>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO students (student_name, roll_no, course, email, phone, password, created_at)
                                       VALUES ('$name','$roll_no','$course','$email','$phone','$password','$created_at')");
        if($insert){
            $msg = "<div class='alert alert-success'>✅ Registration successful! Please login.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>❌ Registration failed!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="text-center">Student Registration</h3>
            <?= $msg; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="student_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Roll No</label>
                    <input type="text" name="roll_no" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Course</label>
                    <input type="text" name="course" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="register" class="btn btn-primary">Register</button>
                </div>
            </form>
            <p class="mt-3 text-center">Already registered? <a href="student_login.php">Login here</a></p>
        </div>
    </div>
</div>
</body>
</html>
