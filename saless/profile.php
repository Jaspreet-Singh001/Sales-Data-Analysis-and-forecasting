<?php 
include 'config.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$uid = $_SESSION['user']['id'];

// FETCH USER
$user = $conn->query("SELECT * FROM users WHERE id='$uid'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->
<div class="sidebar">
<h2>📊 Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="add_sale.php">➕ Add Sales</a>
<a href="export_excel.php">Export Excel</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main" style="display:flex; justify-content:center; align-items:center; flex-direction:column;">
<h2 style="text-align:center;">👤 My Profile</h2>

<div class="center-profile">

<!-- PROFILE IMAGE -->
<div style="text-align:center;">
<img src="uploads/<?= $user['image'] ?? 'default.png' ?>" 
style="width:120px;height:120px;border-radius:50%;object-fit:cover;">
</div>

<br>

<p><b>👤 Name:</b> <?= $user['name'] ?></p>
<p><b>📧 Email:</b> <?= $user['email'] ?></p>
<p><b>📱 Phone:</b> <?= $user['phone'] ?></p>
<p><b>🏙 City:</b> <?= $user['city'] ?></p>
<p><b>🌍 State:</b> <?= $user['state'] ?></p>

<br>

<a href="edit_profile.php" class="btn">✏ Edit Profile</a>
<a href="dashboard.php" class="btn btn-outline">⬅ Back</a>

</div>

</div>
</div>

</body>
</html>