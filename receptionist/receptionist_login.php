<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($query) == 1) {
        $row = mysqli_fetch_assoc($query);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['name'];
            header("Location: ../receptionist/dashboard.php");
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Receptionist Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
}
.card{
    border-radius:20px;
}
</style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="card p-4 shadow" style="width:400px">
<h4 class="text-center mb-3">Receptionist Login</h4>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="post">
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button name="login" class="btn btn-success w-100">Login</button>
</form>

<p class="text-center mt-2">
<a href="../forgot_password.php?user=admin">Forgot Password?</a>
</p>

<!-- <p class="text-center mt-3">
<a href="admin_">Create Admin Account</a> -->
</p>
</div>

</body>
</html>
