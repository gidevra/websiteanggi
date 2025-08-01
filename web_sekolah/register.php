<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password !== $password2) {
        $error = "Password dan konfirmasi password tidak cocok.";
    } else {
        // Cek username sudah ada atau belum
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $error = "Username sudah digunakan.";
        } else {
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password) VALUES ('$username', '$passHash')";
            if ($conn->query($sql)) {
                $success = "Registrasi berhasil. Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Register Akun SMKN 64 Jakarta</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #ffe6f0;
    color: #4a0033;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
  }
  .register-box {
    background: white;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(214, 51, 108, 0.5);
    width: 320px;
    text-align: center;
  }
  h2 {
    margin-bottom: 25px;
  }
  input[type="text"], input[type="password"] {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 15px;
    border: 2px solid #d6336c;
    border-radius: 12px;
    font-size: 15px;
  }
  input[type="submit"] {
    background-color: #d6336c;
    border: none;
    color: white;
    font-weight: 700;
    padding: 12px;
    width: 100%;
    border-radius: 15px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }
  input[type="submit"]:hover {
    background-color: #b02a59;
  }
  .error {
    color: red;
    margin-bottom: 15px;
    font-weight: 600;
  }
  .success {
    color: green;
    margin-bottom: 15px;
    font-weight: 600;
  }
  .login-link {
    margin-top: 15px;
    font-size: 14px;
  }
  .login-link a {
    color: #d6336c;
    text-decoration: none;
  }
  .login-link a:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>
  <div class="register-box">
    <h2>Daftar Akun Baru</h2>
    <?php if($error): ?>
      <div class="error"><?= $error ?></div>
    <?php elseif($success): ?>
      <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Username" required autofocus />
      <input type="password" name="password" placeholder="Password" required />
      <input type="password" name="password2" placeholder="Konfirmasi Password" required />
      <input type="submit" value="Daftar" />
    </form>
    <div class="login-link">
      Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
  </div>
</body>
</html>
