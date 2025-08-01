<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda - SMKN 64 Jakarta</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f5ff;
      color: #333;
      margin: 0; padding: 0;
    }
    main {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
    }
    h2 {
      color: #7c3aed; /* ungu */
      margin-bottom: 25px;
      text-align: center;
    }
    .welcome {
      display: flex;
      gap: 30px;
      margin-bottom: 40px;
      align-items: center;
      flex-wrap: wrap;
      justify-content: center;
    }
    .welcome-text {
      flex: 1 1 400px;
      font-size: 18px;
      line-height: 1.6;
      color: #555;
    }
    .welcome-photo {
      flex: 0 0 180px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgb(124 58 237 / 0.4);
    }
    .welcome-photo img {
      width: 100%;
      display: block;
      height: auto;
    }
    .foto-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      grid-gap: 18px;
    }
    .foto-grid div {
      border-radius: 12px;
      overflow: hidden;
      cursor: pointer;
      box-shadow: 0 3px 12px rgb(0 0 0 / 0.1);
      transition: transform 0.25s ease;
    }
    .foto-grid div:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 25px rgb(124 58 237 / 0.6);
    }
    .foto-grid img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
      user-select: none;
      -webkit-user-drag: none;
    }
  </style>
</head>
<body>
  <main>
    <h2>🏫 SMKN 64 JAKARTA</h2>
    <div class="welcome">
      <div class="welcome-text">
        <p>Selamat datang di website resmi SMKN 64 Jakarta. Kami berkomitmen memberikan pendidikan terbaik dengan fasilitas modern dan tenaga pengajar profesional untuk mencetak generasi unggul dan siap bersaing di dunia industri.</p>
        <p>Kami berharap Anda menemukan semua informasi yang dibutuhkan dan bergabung bersama kami dalam membangun masa depan gemilang.</p>
      </div>
      <div class="welcome-photo">
        <img src="images/kepsek.png" alt="Foto Kepala Sekolah SMKN 64 Jakarta" />
      </div>
    </div>

    <div class="foto-grid">
      <div><img src="images/sekolah.png" alt="Foto Kegiatan 1" /></div>
      <div><img src="images/lantai2.png" alt="Foto Kegiatan 2" /></div>
      <div><img src="images/isi.png" alt="Foto Kegiatan 3" /></div>
      <div><img src="images/lapangan.png" alt="Foto Kegiatan 4" /></div>
    </div>
  </main>
</body>
</html>
