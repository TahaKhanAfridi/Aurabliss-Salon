<?php
$conn = mysqli_connect("localhost", "root", "", "aurabliss_salon");
if (!$conn) {
    die("DB FAILED: " . mysqli_connect_error());
}
?>
