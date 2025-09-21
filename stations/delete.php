<?php
require_once(__DIR__ . '/../config.php');
$id = intval($_GET['id'] ?? 0);
$deleted = false;
if ($id > 0) {
  $stmt = $conn->prepare('DELETE FROM stations WHERE id=?');
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $deleted = true;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hapus Stasiun</title>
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
      max-width: 420px;
      margin: 56px auto 32px auto;
      padding: 40px 36px 32px 36px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.13);
      position: relative;
      z-index: 2;
      animation: fadeInUp 0.8s cubic-bezier(.39,.575,.565,1.000);
      text-align: center;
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
      color: #d90429;
      margin-bottom: 18px;
      font-size: 2rem;
      font-weight: 700;
      animation: fadeIn 1s;
      text-shadow: 0 2px 8px #caf0f8;
    }
    @keyframes fadeIn {
      from { opacity: 0;}
      to { opacity: 1;}
    }
    .bmkg-logo {
      display: block;
      margin: 0 auto 18px auto;
      width: 90px;
      animation: logoPop 1s;
      filter: drop-shadow(0 2px 8px #90e0ef);
    }
    @keyframes logoPop {
      0% { transform: scale(0.7); opacity: 0;}
      80% { transform: scale(1.1);}
      100% { transform: scale(1); opacity: 1;}
    }
    .message {
      font-size: 1.1rem;
      color: #023e8a;
      margin-bottom: 24px;
      animation: fadeIn 1.2s;
    }
    a {
      color: #0096c7;
      text-decoration: none;
      font-size: 16px;
      font-weight: 500;
      transition: color 0.2s;
      animation: fadeIn 1.5s;
      border: 1.5px solid #00b4d8;
      padding: 8px 22px;
      border-radius: 8px;
      background: #f1faff;
      margin-top: 12px;
      display: inline-block;
    }
    a:hover {
      text-decoration: underline;
      color: #fff;
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      border-color: #0077b6;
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
    <h1>Hapus Stasiun</h1>
    <div class="message">
      <?php if ($deleted): ?>
        Data stasiun berhasil dihapus.
      <?php else: ?>
        Data tidak ditemukan atau sudah dihapus.
      <?php endif; ?>
    </div>
    <a href="index.php">Kembali ke Daftar</a>
  </div>
  <!-- Decorative SVG waves -->
  <svg class="waves" viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path fill="#48cae4" fill-opacity="0.35" d="M0,80 C360,120 1080,0 1440,80 L1440,120 L0,120 Z"></path>
    <path fill="#00b4d8" fill-opacity="0.18" d="M0,100 C400,140 1040,20 1440,100 L1440,120 L0,120 Z"></path>
    <path fill="#0077b6" fill-opacity="0.12" d="M0,120 C480,160 960,40 1440,120 L1440,120 L0,120