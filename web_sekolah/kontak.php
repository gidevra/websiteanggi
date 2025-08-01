<?php
// koneksi & session (pastikan $conn tersedia)
if (session_status() === PHP_SESSION_NONE) session_start();
require 'db.php';

$berhasil = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['pesan']);

    if (empty($nama) || empty($email) || empty($pesan)) {
        $error = "Semua kolom harus diisi!";
    } else {
        $stmt = $conn->prepare("INSERT INTO kontak (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $pesan);
        if ($stmt->execute()) {
            $berhasil = "Pesan berhasil dikirim!";
        } else {
            $error = "Gagal menyimpan pesan.";
        }
    }
}
?>

<section>
  <h2 style="color:#9333ea;">Hubungi Kami</h2>

  <?php if ($berhasil): ?>
    <p style="color:green;font-weight:bold;"><?= $berhasil ?></p>
  <?php elseif ($error): ?>
    <p style="color:red;font-weight:bold;"><?= $error ?></p>
  <?php endif; ?>

  <form method="POST" style="margin-top:20px;">
    <label>Nama</label><br>
    <input type="text" name="nama" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"><br><br>
    
    <label>Email</label><br>
    <input type="email" name="email" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"><br><br>

    <label>Pesan</label><br>
    <textarea name="pesan" rows="5" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"></textarea><br><br>

    <button type="submit" style="padding:10px 20px;background:#f472b6;color:white;border:none;border-radius:10px;cursor:pointer;">Kirim Pesan</button>
  </form>
</section>
