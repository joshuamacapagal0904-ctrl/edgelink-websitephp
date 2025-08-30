<?php
$servername = "localhost";
$dbuser = "root";   
$dbpass = "";       
$dbname = "edgelink_db";

$conn = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
