<?php
include 'config.php';

if(!isset($_SESSION['user'])) header("Location: login.php");

$uid = $_SESSION['user']['id'];

// HEADERS
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=sales_report.xls");

// COLUMN HEADINGS
echo "Product\tAmount\tQuantity\tDate\n";

// DATA
$res = $conn->query("SELECT * FROM sales WHERE user_id='$uid'");

while($row = $res->fetch_assoc()){

    // FORMAT DATE (IMPORTANT FIX)
    $date = date("d-m-Y", strtotime($row['sale_date']));

    echo $row['product_name']."\t".
         $row['amount']."\t".
         $row['quantity']."\t".
         $date."\n";
}
?>