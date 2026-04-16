<?php 
include 'config.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pass = $_POST['password'];
    $cpass = $_POST['cpassword'];

    // PASSWORD MATCH CHECK
    if($pass != $cpass){
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $conn->query("INSERT INTO users(name,email,phone,city,state,password)
        VALUES('$name','$email','$phone','$city','$state','$hash')");

        echo "<script>alert('Registered Successfully');window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">
<div class="form-box">

<h2 style="text-align:center;">📝 Register</h2>

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="text" name="city" placeholder="City" required>

<input type="text" name="state" placeholder="State" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="cpassword" placeholder="Confirm Password" required>

<button name="register">Register</button>

</form>

<br>
<a href="login.php" class="btn">Already have account? Login</a>

</div>
</div>

</body>
</html>