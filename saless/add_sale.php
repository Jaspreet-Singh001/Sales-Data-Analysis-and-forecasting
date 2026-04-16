<?php 
include 'config.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$uid = $_SESSION['user']['id'];

$editData=null;

// EDIT LOAD
if(isset($_GET['edit'])){
$res=$conn->query("SELECT * FROM sales WHERE id='$_GET[edit]' AND user_id='$uid'");
$editData=$res->fetch_assoc();
}

// ADD
if(isset($_POST['add'])){
$conn->query("INSERT INTO sales(user_id,product_name,amount,quantity,sale_date)
VALUES('$uid','$_POST[product]','$_POST[amount]','$_POST[qty]','$_POST[date]')");
header("Location: dashboard.php");
}

// UPDATE
if(isset($_POST['update'])){
$conn->query("UPDATE sales SET 
product_name='$_POST[product]',
amount='$_POST[amount]',
quantity='$_POST[qty]',
sale_date='$_POST[date]'
WHERE id='$_POST[id]' AND user_id='$uid'");
header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add/Edit Sale</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

<div class="sidebar">
<h2>📊 Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="#">➕ Add Sales</a>
<a href="export_excel.php">Export Excel</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<h2><?= $editData ? "✏️ Edit Sale" : "➕ Add New Sale" ?></h2>

<div class="form-box">
<form method="post">

<input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

<input name="product" placeholder="Product Name" value="<?= $editData['product_name'] ?? '' ?>" required>
<input name="amount" placeholder="Amount" value="<?= $editData['amount'] ?? '' ?>" required>
<input name="qty" placeholder="Quantity" value="<?= $editData['quantity'] ?? '' ?>" required>
<input type="date" name="date" value="<?= $editData['sale_date'] ?? '' ?>" required>

<button name="<?= $editData ? 'update' : 'add' ?>">
<?= $editData ? 'Update Sale' : 'Add Sale' ?>
</button>

</form>
</div>

</div>
</div>

</body>
</html>