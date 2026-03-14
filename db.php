<?php
$servername = "sql303.infinityfree.com"; 
$username = "if0_40776002";              
$password = "********";        
$dbname = "if0_40776002_brandpearl";     

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>