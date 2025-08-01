<?php
session_start();
require "db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Contoh query login, asumsikan ada kolom role di tabel users (admin/user)
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Asumsikan password sudah di-hash, gunakan password_verify
        if (password_verify($password, $user['password'])) {
            // Login sukses
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];  // Simpan role admin/user
            header('Location: index.php');
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Login SMKN 64 Jakarta</title>
<style>
  body { font-family: Arial, sans-serif; background: #f8e8f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
  form { background: #fff0f6; padding: 30px; border-radius: 12px; box-shadow: 0 8px 15px rgba(219, 112, 147, 0.25); width: 320px; }
  h2 { color: #c026d3; margin-bottom: 20px; text-align: center; }
  input { width: 100%; padding: 10px; margin: 10px 0; border: 2px solid #d8b4fe; border-radius: 8px; }
  button { width: 100%; background: #d946ef; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; }
  button:hover { background: #a21caf; }
  .error { color: red; text-align: center; margin-bottom: 10px; }
</style>
</head>
<body>

<form method="POST" action="">
  <h2>Login SMKN 64 Jakarta</h2>
  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <input type="text" name="username" placeholder="Username" required autofocus />
  <input type="password" name="password" placeholder="Password" required />
  <button type="submit">Login</button>
</form>

</body>
</html>
