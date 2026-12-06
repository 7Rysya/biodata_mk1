<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "biodata_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}
?>