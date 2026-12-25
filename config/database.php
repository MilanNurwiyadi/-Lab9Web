<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan1";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    error_log(mysqli_connect_error());
    http_response_code(500);
    exit("Koneksi database gagal.");
}

?>