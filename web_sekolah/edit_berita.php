<?php
session_start();
require 'db.php';

// Cek apakah user admin sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit;
}

// Ambil ID berita dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?page=berita');
    exit;
}

$id = intval($_GET['id']);
$error = '';
$success = '';

// Ambil data berita berdasarkan ID
$sql = "SELECT * FROM berita WHERE id = $id LIMIT 1";
$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) {
    die('Berita tidak ditemukan.');
}

$berita = $result->fetch_assoc();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $conn->real_escape_string($_POST['judul']);
    $isi = $conn->real_escape_string($_POST['isi']);

    // Cek apakah ada foto baru yang diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'images/';
        $tmpName = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;

        // Validasi tipe file (opsional)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['foto']['type'], $allowedTypes)) {
            $error = "Format foto tidak didukung. Gunakan JPG, PNG, atau GIF.";
        } else {
            // Pindahkan file ke folder images
            if (move_uploaded_file($tmpName, $targetFile)) {
                // Update dengan foto baru
                $foto = $conn->real_escape_string($fileName);
            } else {
                $error = "Gagal mengupload foto.";
            }
        }
    } else {
        // Jika tidak upload foto baru, pakai foto lama
        $foto = $berita['foto'];
    }

    if (!$error) {
        // Update database
        $updateSql = "UPDATE berita SET judul='$judul', isi='$isi', foto='$foto' WHERE id=$id";
        if ($conn->query($updateSql)) {
            $success = "Berita berhasil diperbarui.";
            // Ambil ulang data berita terbaru
            $result = $conn->query("SELECT * FROM berita WHERE id = $id LIMIT 1");
            $berita = $result->fetch_assoc();
        } else {
            $error = "Gagal memperbarui berita: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Edit Berita - SMKN 64 Jakarta</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9f7ff;
    padding: 30px;
    max-width: 700px;
    margin: auto;
  }
  h2 {
    color: #7c3aed;
    margin-bottom: 25px;
    text-align: center;
  }
  form {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.15);
  }
  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #5b21b6;
  }
  input[type="text"], textarea {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 16px;
    resize: vertical;
  }
  input[type="file"] {
    margin-bottom: 20px;
  }
  button {
    background: #7c3aed;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 16px;
    width: 100%;
    transition: background 0.3s ease;
  }
  button:hover {
    background: #5b21b6;
  }
  .message {
    margin-bottom: 20px;
    text-align: center;
    font-weight: 600;
  }
  .error {
    color: #d33;
  }
  .success {
    color: #2a8;
  }
  .current-photo {
    display: block;
    margin-bottom: 20px;
    max-width: 200px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(124,58,237,0.3);
  }
  .back-link {
    display: inline-block;
    margin-bottom: 25px;
    color: #7c3aed;
    text-decoration: none;
    font-weight: 600;
  }
  .back-link:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

<a href="index.php?page=berita" class="back-link">← Kembali ke Berita</a>

<h2>Edit Berita</h2>

<?php if ($error): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="message success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <label for="judul">Judul</label>
  <input type="text" id="judul" name="judul" required value="<?= htmlspecialchars($berita['judul']) ?>" />

  <label for="isi">Isi Berita</label>
  <textarea id="isi" name="isi" rows="7" required><?= htmlspecialchars($berita['isi']) ?></textarea>

  <label>Foto Saat Ini</label>
  <img src="images/<?= htmlspecialchars($berita['foto']) ?>" alt="Foto Berita" class="current-photo" />

  <label for="foto">Ganti Foto (opsional)</label>
  <input type="file" id="foto" name="foto" accept="image/*" />

  <button type="submit">Simpan Perubahan</button>
</form>

</body>
</html>
