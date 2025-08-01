<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "web_sekolah";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
