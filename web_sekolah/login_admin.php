<?php
session_start();
require 'db.php';

$error = '';
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: index.php'); // arahkan ke halaman utama admin (bisa juga ke halaman edit berita)
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE username='$username' AND role='admin'");
    if ($res && $res->num_rows === 1) {
        $admin = $res->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['username'] = $admin['username'];
            $_SESSION['role'] = 'admin';
            header('Location: index.php'); // atau halaman admin yang sesuai
            exit;
        } else {
            $error = "Password admin salah";
        }
    } else {
        $error = "Akun admin tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login Admin</title></head>
<body>
  <!-- Form login seperti yang sudah kamu punya -->
</body>
</html>
