<?php
session_start();

$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "nexus-ai";

$connection = mysqli_connect($hostname, $user, $password, $db_name);

// if($connection){
//     echo "DB Connection Successfull";
// }
// else {
//     echo "Error";
// }
?>