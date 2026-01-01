

<?php

$serverName = "localhost";
$username = "root";
$password = "";
$dbname = "supermarket texas";

$conn = mysqli_connect($serverName, $username, $password, $dbname);
// OR: $con = mysqli_connect( "localhost", "root","", "supermarket texas");

if(!$conn){
    die('Connection failed: ' . mysqli_error($conn));
}
?>