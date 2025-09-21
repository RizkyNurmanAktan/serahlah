<?php
require_once(__DIR__ . '/../config.php');
$res = $conn->query("SELECT * FROM stations ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Stasiun</title>
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', Arial, sans-serif;
      background: linear-gradient(135deg, #00b4d8 0%, #48cae4 100%);
      min-height: 100vh;
      margin: 0;
      padding: 0;
      color: #222;
      overflow-x: hidden;
    }
    .container {
      background: #fff;
      max-width: 1100px;
      margin: 56px auto 32px auto;
      padding: 36px 32px 32px 32px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.13);
      position: relative;
      z-index: 2;
      animation: fadeInUp 0.8s cubic-bezier(.39,.575,.565,1.000);
    }
    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(40px);}
      100% { opacity: 1; transform: translateY(0);}
    }
    h1 {
      color: #0077b6;
      text-align: center;
      margin-bottom: 28px;
      letter-spacing: 1px;
      font-size: 2.1rem;
      font-weight: 700;
      animation: fadeIn 1s;
      text-shadow: 0 2px 8px #caf0f8;
    }
    @keyframes fadeIn {
      from { opacity: 0;}
      to { opacity: 1;}
    }
    .actions {
      text-align: center;
      margin-bottom: 24px;
      animation: fadeIn 1.2s;
    }
    .actions a {
      color: #fff;
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      text-decoration: none;
      font-size: 16px;
      font-weight: 600;
      padding: 10px 22px;
      border-radius: 8px;
      margin: 0 8px;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 2px 8px rgba(0,180,216,0.08);
      border: none;
      display: inline-block;
    }
    .actions a:hover {
      background: linear-gradient(90deg, #0077b6 0%, #00b4d8 100%);
      color: #caf0f8;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      background: #f1faff;
      border-radius: 12px;
      overflow: hidden;
      animation: fadeIn 1.3s;
    }
    th, td {
      padding: 12px 10px;
      text-align: left;
      border-bottom: 1.5px solid #caf0f8;
    }
    th {
      background: #90e0ef;
      color: #023e8a;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    tr:last-child td {
      border-bottom: none;
    }
    td {
      font-size: 1rem;
      color: #222;
    }
    .aksi-link {
      color: #0096c7;
      text-decoration: none;
      font-weight: 500;
      margin-right: 8px;
      transition: color 0.2s;
      border-radius: 6px;
      padding: 5px 12px;
      background: #e0f7fa;
    }
    .aksi-link:hover {
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      color: #fff;
      text-decoration: underline;
    }
    .bmkg-logo {
      display: block;
      margin: 0 auto 18px auto;
      width: 92px;
      animation: logoPop 1s;
      filter: drop-shadow(0 2px 8px #90e0ef);
    }
    @keyframes logoPop {
      0% { transform: scale(0.7); opacity: 0;}
      80% { transform: scale(1.1);}
      100% { transform: scale(1); opacity: 1;}
    }
    .waves {
      position: fixed;
      left: 0; right: 0; bottom: 0;
      z-index: 0;
      height: 120px;
      pointer-events: none;
    }
    @media (max-width: 900px) {
      .container { max-width: 99vw; padding: 18px 2vw 18px 2vw;}
      table, th, td { font-size: 0.95rem;}
      .bmkg-logo { width: 60px;}
    }
    @media (max-width: 600px) {
      .container { padding: 10px 2vw 10px 2vw;}
      h1 { font-size: 1.3rem;}
      .bmkg-logo { width: 44px;}
      th, td { padding: 7px 4px;}
    }
    .status-badge {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 8px;
      font-size: 0.98em;
      font-weight: 600;
      color: #fff;
      background: #43aa8b;
      margin-right: 4px;
    }
    .status-problem { background: #d90429; }
    .status-safe { background: #43aa8b; }
    .status-unknown { background: #adb5bd; }
  </style>
</head>
<body>
  <div class="container">
    <img src="logo-bmkg.webp" alt="BMKG Logo" class="bmkg-logo">
    <h1>Daftar Stasiun</h1>
    <div class="actions">
      <a href="create.php">Tambah Stasiun</a>
      <a href="../">Kembali ke Peta</a>
    </div>
    <table>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kode</th>
        <th>Tipe</th>
        <th>Provinsi</th>
        <th>Lon</th>
        <th>Lat</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
      <?php while($r=$res->fetch_assoc()){ 
        $status = isset($r['status']) ? $r['status'] : '';
        $badgeClass = $status === 'problem' ? 'status-badge status-problem' : ($status === 'safe' ? 'status-badge status-safe' : 'status-badge status-unknown');
        $badgeText = $status === 'problem' ? 'Problem' : ($status === 'safe' ? 'Aman' : 'Tidak Diketahui');
      ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['code']) ?></td>
        <td><?= htmlspecialchars($r['type']) ?></td>
        <td><?= htmlspecialchars($r['province']) ?></td>
        <td><?= $r['longitude'] ?></td>
        <td><?= $r['latitude'] ?></td>
        <td>
          <span class="<?= $badgeClass ?>"><?= $badgeText ?></span>
          <a class="aksi-link" href="status.php?id=<?= $r['id'] ?>">Edit Status</a>
        </td>
        <td>
          <a class="aksi-link" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
          <a class="aksi-link" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
  <!-- Decorative SVG waves -->
  <svg class="waves" viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path fill="#48cae4" fill-opacity="0.35" d="M0,80 C360,120 1080,0 1440,80 L1440,120 L0,120 Z"></path>
    <path fill="#00b4d8" fill-opacity="0.18" d="M0,100 C400,140 1040,20 1440,100 L1440,120 L0,120 Z"></path>
    <path fill="#0077b6" fill-opacity="0.12" d="M0,120 C480,160 960,40 1440,120 L1440,120 L0,120 Z"></path>
  </svg>
</body>
</html>