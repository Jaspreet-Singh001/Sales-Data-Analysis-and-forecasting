<?php 
include 'config.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$uid = $_SESSION['user']['id'];

// DELETE
if(isset($_GET['delete'])){
$conn->query("DELETE FROM sales WHERE id='$_GET[delete]' AND user_id='$uid'");
}

// DATA
$data=$conn->query("SELECT * FROM sales WHERE user_id='$uid' ORDER BY sale_date DESC");

// TOTALS
$total=$conn->query("SELECT SUM(amount) t FROM sales WHERE user_id='$uid'")->fetch_assoc()['t'] ?? 0;
$weekly=$conn->query("SELECT SUM(amount) t FROM sales WHERE user_id='$uid' AND YEARWEEK(sale_date)=YEARWEEK(NOW())")->fetch_assoc()['t'] ?? 0;
$monthly=$conn->query("SELECT SUM(amount) t FROM sales WHERE user_id='$uid' AND MONTH(sale_date)=MONTH(NOW())")->fetch_assoc()['t'] ?? 0;
$yearly=$conn->query("SELECT SUM(amount) t FROM sales WHERE user_id='$uid' AND YEAR(sale_date)=YEAR(NOW())")->fetch_assoc()['t'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
<div class="main">

<h2>📊 Sales Dashboard</h2>

<!-- STATS -->
<div class="stats">
<div>Total ₹<?= $total ?></div>
<div>This Week ₹<?= $weekly ?></div>
<div>This Month ₹<?= $monthly ?></div>
<div>This Year ₹<?= $yearly ?></div>
</div>

<!-- TABLE -->
<div class="section">
<h3>📋 Sales Records</h3>
<table>
<tr><th>Product</th><th>Amount</th><th>Qty</th><th>Date</th><th>Action</th></tr>

<?php while($r=$data->fetch_assoc()){ ?>
<tr>
<td><?= $r['product_name'] ?></td>
<td><?= $r['amount'] ?></td>
<td><?= $r['quantity'] ?></td>
<td><?= $r['sale_date'] ?></td>
<td>
<a href="add_sale.php?edit=<?= $r['id'] ?>">Edit</a> |
<a href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- CHART SECTION -->
<div class="section">
<h3>📊 Data Visualization</h3>

<div class="chart-grid">
    <canvas id="barChart"></canvas>
    <canvas id="lineChart"></canvas>
    <canvas id="pieChart"></canvas>
</div>

</div>

<script>
let labels=[], dataVals=[];
</script>

<?php
$data2=$conn->query("SELECT * FROM sales WHERE user_id='$uid'");
while($r=$data2->fetch_assoc()){
?>
<script>
labels.push("<?= $r['product_name'] ?>");
dataVals.push(<?= $r['amount'] ?>);
</script>
<?php } ?>

<script>

// PREMIUM COLORS
let colors=['#00c6ff','#0072ff','#ff7eb3','#42e695','#f9d423','#ff4e50'];

// BAR
new Chart(barChart,{
type:'bar',
data:{
labels:labels,
datasets:[{
label:'Sales',
data:dataVals,
backgroundColor:colors
}]
}
});

// LINE
new Chart(lineChart,{
type:'line',
data:{
labels:labels,
datasets:[{
label:'Trend',
data:dataVals,
borderColor:'#00c6ff',
fill:false
}]
}
});

// PIE
new Chart(pieChart,{
type:'pie',
data:{
labels:labels,
datasets:[{
data:dataVals,
backgroundColor:colors
}]
}
});

</script>

</div>
</div>

</body>
</html>