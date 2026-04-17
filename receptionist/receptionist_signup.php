<?php
include("../config/db.php");

$msg = "";

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {
        mysqli_query($conn,
            "INSERT INTO admins(name,email,password)
             VALUES('$name','$email','$password')");
        $msg = "Receptionist registered successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Receptionist Signup</title>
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
<h4 class="text-center mb-3">Receptionist Registration</h4>

<?php if($msg!=""){ ?>
<div class="alert alert-info"><?= $msg ?></div>
<?php } ?>

<form method="post">
    <input class="form-control mb-3" type="text" name="name" placeholder="Full Name" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button name="signup" class="btn btn-primary w-100">Register</button>
</form>

<p class="text-center mt-3">
<a href="receptionist_login.php">Already have an account?</a>
</p>
</div>

</body>
</html>
