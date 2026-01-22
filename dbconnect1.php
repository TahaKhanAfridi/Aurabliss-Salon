<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "aurabliss_salon";

$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");
?>