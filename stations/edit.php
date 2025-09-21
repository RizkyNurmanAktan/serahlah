<?php
require_once(__DIR__ . '/../config.php');
$id = intval($_GET['id'] ?? 0);
$res = $conn->query('SELECT * FROM stations WHERE id=' . $id);
if (!$row = $res->fetch_assoc()) { echo 'Data tidak ditemukan'; exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=$_POST['name']; $code=$_POST['code']; $type=$_POST['type']; $province=$_POST['province'];
  $lat=floatval($_POST['latitude']); $lon=floatval($_POST['longitude']);
  $stmt=$conn->prepare('UPDATE stations SET name=?, code=?, type=?, province=?, longitude=?, latitude=? WHERE id=?');
  $stmt->bind_param('ssssddi',$name,$code,$type,$province,$lon,$lat,$id);
  $stmt->execute();
  header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Stasiun</title>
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
      max-width: 440px;
      margin: 56px auto 32px auto;
      padding: 40px 36px 32px 36px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.13);
      position: relative;
      z-index: 2;
      animation: fadeInUp 0.8s cubic-bezier(.39,.575,.565,1.000);
    }
    .container::before {
      content: "";
      position: absolute;
      left: -30px; top: -30px; right: -30px; bottom: -30px;
      background: linear-gradient(120deg, #caf0f8 0%, #90e0ef 100%);
      z-index: -1;
      border-radius: 28px;
      opacity: 0.18;
      filter: blur(8px);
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
    label {
      display: block;
      margin-bottom: 16px;
      font-weight: 500;
      color: #023e8a;
      font-size: 1.05rem;
      letter-spacing: 0.5px;
      animation: fadeIn 1.2s;
    }
    input {
      width: 100%;
      padding: 12px 14px;
      margin-top: 6px;
      margin-bottom: 2px;
      border: 1.5px solid #90e0ef;
      border-radius: 10px;
      font-size: 16px;
      background: #f1faff;
      transition: border 0.2s, box-shadow 0.2s;
      box-sizing: border-box;
      animation: fadeIn 1.3s;
    }
    input:focus {
      border-color: #00b4d8;
      outline: none;
      box-shadow: 0 0 0 2px #caf0f8;
    }
    button {
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      color: #fff;
      border: none;
      padding: 13px 32px;
      border-radius: 10px;
      font-size: 18px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
      margin-right: 10px;
      margin-top: 12px;
      box-shadow: 0 2px 12px rgba(0,180,216,0.10);
      animation: fadeIn 1.4s;
      letter-spacing: 1px;
    }
    button:hover {
      background: linear-gradient(90deg, #0077b6 0%, #00b4d8 100%);
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 18px rgba(0,180,216,0.18);
    }
    a {
      color: #0096c7;
      text-decoration: none;
      font-size: 16px;
      margin-left: 8px;
      font-weight: 500;
      transition: color 0.2s;
      animation: fadeIn 1.5s;
    }
    a:hover {
      text-decoration: underline;
      color: #0077b6;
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
    @media (max-width: 600px) {
      .container { max-width: 98vw; padding: 18px 6vw 18px 6vw;}
      h1 { font-size: 1.3rem;}
      .bmkg-logo { width: 60px;}
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="logo-bmkg.webp" alt="BMKG Logo" class="bmkg-logo">
    <h1>Edit Stasiun #<?= $row['id'] ?></h1>
    <form method="post" autocomplete="off">
      <label>Nama
        <input name="name" value="<?= htmlspecialchars($row['name']) ?>" required placeholder="Nama Stasiun">
      </label>
      <label>Kode
        <input name="code" value="<?= htmlspecialchars($row['code']) ?>" placeholder="Kode Stasiun">
      </label>
      <label>Tipe
        <input name="type" value="<?= htmlspecialchars($row['type']) ?>" placeholder="Tipe Stasiun">
      </label>
      <label>Provinsi
        <input name="province" value="<?= htmlspecialchars($row['province']) ?>" placeholder="Provinsi">
      </label>
      <label>Latitude
        <input name="latitude" value="<?= $row['latitude'] ?>" required placeholder="-6.12345">
      </label>
      <label>Longitude
        <input name="longitude" value="<?= $row['longitude'] ?>" required placeholder="106.12345">
      </label>
      <button type="submit">Simpan</button>
      <a href="index.php">Batal</a>
    </form>
  </div>
  <!-- Decorative SVG waves -->
  <svg class="waves" viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path fill="#48cae4" fill-opacity="0.35" d="M0,80 C360,120 1080,0 1440,80 L1440,120 L0,120 Z"></path>
    <path fill="#00b4d8" fill-opacity="0.18" d="M0,100 C400,140 1040,20 1440,100 L1440,120 L0,120 Z"></path>
    <path fill="#0077b6" fill-opacity="0.12" d="M0,120 C480,160 960,40 1440,120 L1440,120 L0,120 Z"></path>
  </svg>