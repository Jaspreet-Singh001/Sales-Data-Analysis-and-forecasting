<?php 
include 'config.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$uid = $_SESSION['user']['id'];
$msg = "";

// FETCH USER
$user = $conn->query("SELECT * FROM users WHERE id='$uid'")->fetch_assoc();


// UPDATE PROFILE
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $state = $_POST['state'];

    if($_FILES['img']['name']){
        $img = time().$_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "uploads/".$img);

        $conn->query("UPDATE users SET 
        name='$name', email='$email', phone='$phone', city='$city', state='$state', image='$img' 
        WHERE id='$uid'");
    } else {
        $conn->query("UPDATE users SET 
        name='$name', email='$email', phone='$phone', city='$city', state='$state' 
        WHERE id='$uid'");
    }

    $msg = "Profile Updated Successfully";
}


// CHANGE PASSWORD
if(isset($_POST['change_pass'])){
    $old = $_POST['old'];
    $new = $_POST['new'];
    $confirm = $_POST['confirm'];

    // CHECK OLD PASSWORD
    if(password_verify($old, $user['password'])){

        if($new == $confirm){
            $newHash = password_hash($new, PASSWORD_DEFAULT);

            $conn->query("UPDATE users SET password='$newHash' WHERE id='$uid'");
            $msg = "Password Changed Successfully";
        } else {
            $msg = "New Password & Confirm Password do not match";
        }

    } else {
        $msg = "Wrong Old Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->
<div class="sidebar">
<h2>📊 Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="add_sale.php">➕ Add Sales</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2 style="text-align:center;">✏ Edit Profile</h2>

<!-- PROFILE UPDATE -->
<div class="section">
<h3>👤 Update Profile</h3>

<div class="form-box">
<form method="post" enctype="multipart/form-data">
<input type="text" name="name" value="<?= $user['name'] ?>" required>
<input type="email" name="email" value="<?= $user['email'] ?>" required>
<input name="phone" value="<?= $user['phone'] ?>" placeholder="Phone" required>
<input name="city" value="<?= $user['city'] ?>" placeholder="City" required>
<input name="state" value="<?= $user['state'] ?>" placeholder="State" required>
<input type="file" name="img">

<button name="update">Update Profile</button>
</form>
</div>
</div>


<!-- PASSWORD CHANGE -->
<div class="section">
<h3>🔒 Change Password</h3>

<div class="form-box">
<form method="post">
<input type="password" name="old" placeholder="Old Password" required>
<input type="password" name="new" placeholder="New Password" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>

<button name="change_pass">Change Password</button>
</form>
</div>

</div>

<br>
<div style="text-align:center;">
<a href="profile.php" class="btn btn-outline">⬅ Back</a>
</div>

</div>
</div>

<?php if($msg){ ?>
<script>
Swal.fire('Info','<?= $msg ?>','success');
</script>
<?php } ?>

</body>
</html>