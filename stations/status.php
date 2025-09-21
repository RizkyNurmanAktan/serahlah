<?php
require_once(__DIR__ . '/../config.php');
$id = intval($_GET['id'] ?? 0);

// Ambil data stasiun
$res = $conn->query("SELECT * FROM stations WHERE id=$id");
if (!$row = $res->fetch_assoc()) { echo "Data tidak ditemukan"; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    // Validasi status
    if (!in_array($status, ['safe', 'problem', ''])) $status = '';
    $stmt = $conn->prepare("UPDATE stations SET status=? WHERE id=?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Status Stasiun</title>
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
      padding: 36px 32px 32px 32px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.13);
      position: relative;
      z-index: 2;
      animation: fadeInUp 0.8s cubic-bezier(.39,.575,.565,1.000);
    }
    h1 {
      color: #0077b6;
      text-align: center;
      margin-bottom: 28px;
      letter-spacing: 1px;
      font-size: 1.5rem;
      font-weight: 700;
      animation: fadeIn 1s;
      text-shadow: 0 2px 8px #caf0f8;
    }
    label {
      display: block;
      margin-bottom: 18px;
      font-weight: 500;
      color: #023e8a;
      font-size: 1.05rem;
      letter-spacing: 0.5px;
    }
    select {
      width: 100%;
      padding: 12px 14px;
      margin-top: 6px;
      border: 1.5px solid #90e0ef;
      border-radius: 10px;
      font-size: 16px;
      background: #f1faff;
      transition: border 0.2s, box-shadow 0.2s;
      box-sizing: border-box;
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
    }
    a:hover {
      text-decoration: underline;
      color: #0077b6;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Status Stasiun</h1>
    <form method="post">
      <label>Nama Stasiun<br>
        <input type="text" value="<?= htmlspecialchars($row['name']) ?>" disabled style="width:100%;background:#f1faff;border-radius:8px;border:1px solid #caf0f8;padding:10px 12px;margin-top:6px;">
      </label>
      <label>Status<br>
        <select name="status" required>
          <option value="" <?= $row['status']=='' ? 'selected' : '' ?>>Tidak Diketahui</option>
          <option value="safe" <?= $row['status']=='safe' ? 'selected' : '' ?>>Aman</option>
          <option value="problem" <?= $row['status']=='problem' ? 'selected' : '' ?>>Problem</option>
        </select>
      </label>
      <button type="submit">Simpan</button>
      <a href="index.php">Batal</a>
    </form>
  </div>