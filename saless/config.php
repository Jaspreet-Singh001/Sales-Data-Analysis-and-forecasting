<?php
session_start();
$conn = new mysqli("localhost","root","","sales_project");
if($conn->connect_error){
    die("Connection Failed");
}
?>