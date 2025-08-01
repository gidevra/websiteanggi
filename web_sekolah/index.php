<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username']);
$role = $_SESSION['role'];

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';

$allowed_pages = ['beranda', 'profil', 'berita', 'kontak', 'edit_berita'];
if (!in_array($page, $allowed_pages)) {
    $page = 'beranda';
}

if ($page === 'edit_berita' && $role !== 'admin') {
    $page = 'beranda'; // non-admin dilarang akses halaman edit_berita
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>SMKN 64 Jakarta</title>
<style>
  :root {
    --soft-purple: #e9d5ff;
    --header-color: #a78bfa;
    --sidebar-bg: #fff0f6;
    --active-color: #d946ef;
    --text-dark: #4b5563;
  }
  * {
    box-sizing: border-box;
    margin: 0; padding: 0;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fff8fc;
    display: flex;
    min-height: 100vh;
    color: var(--text-dark);
  }
  .sidebar {
    width: 220px;
    background-color: var(--sidebar-bg);
    padding: 30px 20px;
    border-right: 2px solid #e5e7eb;
  }
  .sidebar h2 {
    font-size: 20px;
    margin-bottom: 20px;
    color: var(--header-color);
  }
  .sidebar a {
    display: block;
    margin-bottom: 15px;
    padding: 10px 15px;
    border-radius: 10px;
    text-decoration: none;
    color: var(--text-dark);
    font-weight: 500;
    background-color: transparent;
    transition: 0.3s ease;
    cursor: pointer;
  }
  .sidebar a.active,
  .sidebar a:hover {
    background-color: var(--active-color);
    color: white;
  }
  .main-content {
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  header {
    background-color: var(--soft-purple);
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #4b006e;
  }
  header h1 {
    font-size: 24px;
  }
  header .user-info {
    font-weight: 600;
  }
  header a.logout-btn {
    background-color: #fb7185;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    transition: background-color 0.3s;
  }
  header a.logout-btn:hover {
    background-color: #f43f5e;
  }
  main {
    flex: 1;
    padding: 30px 50px;
    background: #f3e8ff;
    overflow-y: auto;
  }
  section {
    background: white;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  }
</style>
</head>
<body>

  <div class="sidebar">
  <h2>Menu</h2>
  <a href="?page=beranda" class="<?= $page === 'beranda' ? 'active' : '' ?>">🏠 Beranda</a>
  <a href="?page=profil" class="<?= $page === 'profil' ? 'active' : '' ?>">🏫 Profil</a>
  <a href="berita.php" class="<?= $page === 'berita' ? 'active' : '' ?>">📰 Berita</a>
  <a href="?page=kontak" class="<?= $page === 'kontak' ? 'active' : '' ?>">📞 Kontak</a>
  
  
  <hr style="margin:20px 0; border:none; border-top:1px solid #d8b4fe;" />
  <a href="login_admin.php" style="
      display:block; 
      background:#d946ef; 
      color:#fff; 
      padding:10px 15px; 
      border-radius:12px; 
      text-align:center; 
      font-weight:bold;
      margin-top:10px;
      box-shadow: 0 4px 12px rgba(217, 70, 239, 0.6);
      ">
      🔐 Login Admin
  </a>
</div>

  <div class="main-content">
    <header>
      <h1>SMKN 64 Jakarta</h1>
      <div class="user-info">
        Halo, <?= $username ?> (<?= $role ?>) 
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
    </header>

    <main>
      <?php
      $file = $page . '.php';
      if (file_exists($file)) {
          include $file;
      } else {
          echo "<section><h2>Halaman tidak ditemukan.</h2></section>";
      }
      ?>
    </main>
  </div>

</body>
</html>
