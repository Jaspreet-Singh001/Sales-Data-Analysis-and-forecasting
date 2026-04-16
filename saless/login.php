<?php 
include 'config.php';

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE email='$email'");
    $row=$res->fetch_assoc();

    if($row && password_verify($pass, $row['password'])){
        $_SESSION['user']=$row;
        header("Location: dashboard.php");
    }else{
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>Login</h2>

<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<!-- REGISTER LINK -->
<p style="text-align:center; margin-top:15px;">
    Don't have an account? 
    <a href="register.php" style="color:#00c6ff; text-decoration:none; font-weight:bold;">
        Register Here
    </a>
</p>

</div>

</body>
</html>