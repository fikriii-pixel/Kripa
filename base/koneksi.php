<?php
$db_server = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "ppkn";

$koneksi = mysqli_connect($db_server, $db_user, $db_password, $db_name);

// Check if connection was successful
// if (!$koneksi) {
//     die("Connection failed: " . mysqli_connect_error());
// }
// echo "Connected successfully";
// 
