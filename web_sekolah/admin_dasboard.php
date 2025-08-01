<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Dashboard Admin - SMKN 64 Jakarta</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9c0c0;
    margin: 0; padding: 0;
}
nav {
    background: #6b30b7;
    color: white;
    padding: 15px;
}
nav a {
    color: white;
    margin-right: 20px;
    text-decoration: none;
    font-weight: bold;
}
nav a:hover {
    text-decoration: underline;
}
.container {
    max-width: 900px;
    margin: 30px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="logout.php">Logout Admin (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
</nav>
<div class="container">
    <h2>Selamat datang di Dashboard Admin</h2>
    <p>Di sini kamu bisa mengelola berita, profil, dan konten lainnya.</p>
    <!-- Kamu bisa buat fitur tambah/edit/hapus berita di sini -->
</div>
</body>
</html>
