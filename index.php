<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// --- LOGIN CHECK ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
  if ($_POST['username'] === 'admin' && $_POST['password'] === 'bmkg123') {
    $_SESSION['user'] = $_POST['username'];
    header("Location: index.php");
    exit;
  } else {
    $error = "⚠️ Username atau password salah!";
  }
}

$isLoggedIn = isset($_SESSION['user']);
if (isset($_POST['logout'])) {
  session_destroy();
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BMKG JAMBI</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: 'Roboto', Arial, sans-serif;
      background: linear-gradient(135deg, #00b4d8 0%, #48cae4 100%);
      color: #222;
      overflow-x: hidden;
    }
    body {
      min-height: 100vh;
      position: relative;
    }
    /* Login Page Styling */
    .login-bg-anim {
      position: fixed;
      left: 0; right: 0; top: 0; bottom: 0;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
    }
    .login-box {
      max-width: 370px;
      margin: 90px auto 0 auto;
      padding: 2.5em 2em 2em 2em;
      background: rgba(255,255,255,0.97);
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(0,180,216,0.13), 0 1.5px 0 #90e0ef;
      text-align: center;
      position: relative;
      z-index: 2;
      animation: fadeInUp 1s cubic-bezier(.39,.575,.565,1.000);
    }
    .login-box h2 {
      margin-bottom: 1.2em;
      color: #0077b6;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 2px 8px #caf0f8;
      animation: fadeIn 1.2s;
    }
    .login-box img {
      width: 80px;
      margin-bottom: 18px;
      filter: drop-shadow(0 2px 8px #90e0ef);
      animation: logoPop 1.2s;
    }
    .login-box input, .login-box button {
      width: 100%;
      margin-bottom: 1.1em;
      padding: 0.85em 1em;
      font-size: 15px;
      border-radius: 8px;
      border: 1.5px solid #90e0ef;
      background: #f1faff;
      transition: border 0.2s, box-shadow 0.2s;
      box-sizing: border-box;
    }
    .login-box input:focus {
      border: 1.5px solid #00b4d8;
      outline: none;
      box-shadow: 0 2px 12px #90e0ef44;
    }
    .login-box button {
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      color: #fff;
      font-weight: 700;
      font-size: 1.1em;
      border: none;
      cursor: pointer;
      box-shadow: 0 2px 12px rgba(0,180,216,0.10);
      letter-spacing: 1px;
      transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    }
    .login-box button:hover {
      background: linear-gradient(90deg, #0077b6 0%, #00b4d8 100%);
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 18px rgba(0,180,216,0.18);
    }
    .error {
      color: #d90429;
      margin-bottom: 1em;
      background: #fff0f3;
      border-radius: 8px;
      padding: 8px 0;
      font-weight: 500;
      animation: shake 0.4s;
    }
    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(40px);}
      100% { opacity: 1; transform: translateY(0);}
    }
    @keyframes fadeIn {
      from { opacity: 0;}
      to { opacity: 1;}
    }
    @keyframes logoPop {
      0% { transform: scale(0.7); opacity: 0;}
      80% { transform: scale(1.1);}
      100% { transform: scale(1); opacity: 1;}
    }
    @keyframes shake {
      0% { transform: translateX(0);}
      20% { transform: translateX(-8px);}
      40% { transform: translateX(8px);}
      60% { transform: translateX(-6px);}
      80% { transform: translateX(6px);}
      100% { transform: translateX(0);}
    }
    /* Animated BMKG waves for login */
    .waves {
      position: absolute;
      left: 0; right: 0; bottom: 0;
      z-index: 1;
      height: 140px;
      pointer-events: none;
      animation: waveMove 12s linear infinite;
    }
    @keyframes waveMove {
      0% { transform: translateX(0);}
      100% { transform: translateX(-120px);}
    }

    /* --- MAP DASHBOARD STYLE --- */
    header {
      background:#0077b6;
      color:#fff;
      padding:1em 2em;
      display:flex;
      justify-content:space-between;
      align-items:center;
      border-radius: 0 0 18px 18px;
      box-shadow: 0 2px 12px #00b4d81a;
      animation: fadeInDown 1.1s;
    }
    @keyframes fadeInDown {
      0% { opacity: 0; transform: translateY(-40px);}
      100% { opacity: 1; transform: translateY(0);}
    }
    header h1 { margin:0; font-size:22px; letter-spacing:1px;}
    header nav a {
      color:#fff;
      margin-right:15px;
      text-decoration:none;
      font-weight:500;
      font-size: 1.08em;
      transition: color 0.2s;
    }
    header nav a:hover { text-decoration:underline; color: #caf0f8;}
    main {
      display: flex;
      height: calc(100vh - 70px);
      animation: fadeInUp 1.2s cubic-bezier(.39,.575,.565,1.000);
      max-width: 1400px;
      margin: 0 auto;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(0,180,216,0.10);
      background: #f1faff;
      position: relative;
      z-index: 2;
    }
    aside {
      width: 300px;
      background: rgba(255,255,255,0.97);
      padding: 2em 1.2em 1.2em 1.2em;
      border-right: 2px solid #90e0ef;
      overflow-y: auto;
      border-radius: 18px 0 0 18px;
      box-shadow: 2px 0 16px #00b4d81a;
      animation: fadeInLeft 1.1s;
      min-height: 100%;
    }
    @keyframes fadeInLeft {
      0% { opacity: 0; transform: translateX(-40px);}
      100% { opacity: 1; transform: translateX(0);}
    }
    aside h2 {
      font-size: 1.1rem;
      margin-top: 0;
      color: #0077b6;
      letter-spacing: 1px;
      margin-bottom: 0.7em;
    }
    aside .card {
      background: #f1faff;
      padding: 14px 12px 12px 12px;
      margin-bottom: 18px;
      border-radius: 12px;
      box-shadow: 0 2px 8px #90e0ef22;
      animation: fadeIn 1.2s;
    }
    aside label, aside input, aside button {
      font-size: 1em;
    }
    aside input[type="text"] {
      width: 100%;
      margin-bottom: 0.7em;
      padding: 0.7em 1em;
      border-radius: 8px;
      border: 1.5px solid #90e0ef;
      background: #f1faff;
      transition: border 0.2s, box-shadow 0.2s;
      box-sizing: border-box;
    }
    aside input[type="text"]:focus {
      border: 1.5px solid #00b4d8;
      outline: none;
      box-shadow: 0 2px 12px #90e0ef44;
    }
    aside button {
      background: linear-gradient(90deg, #00b4d8 0%, #48cae4 100%);
      color: #fff;
      font-weight: 700;
      font-size: 1em;
      border: none;
      border-radius: 8px;
      padding: 0.7em 1.2em;
      cursor: pointer;
      box-shadow: 0 2px 12px rgba(0,180,216,0.10);
      letter-spacing: 1px;
      transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    }
    aside button:hover {
      background: linear-gradient(90deg, #0077b6 0%, #00b4d8 100%);
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 18px rgba(0,180,216,0.18);
    }
    aside ol {
      margin: 0 0 0 1.2em;
      padding: 0;
      font-size: 0.98em;
      color: #222;
    }
    #map {
      flex: 1;
      min-height: 100vh;
      z-index: 1;
      border-radius: 0 18px 18px 0;
      box-shadow: 0 8px 32px rgba(0,180,216,0.10);
      animation: fadeInMap 1.3s;
      margin: 0;
      background: #e0f7fa;
      position: relative;
    }
    @keyframes fadeInMap {
      0% { opacity: 0; transform: scale(0.98);}
      100% { opacity: 1; transform: scale(1);}
    }
    footer {
      text-align: center;
      padding: 10px;
      background: #eee;
      font-size: 13px;
      border-radius: 0 0 18px 18px;
      box-shadow: 0 -2px 12px #00b4d81a;
      animation: fadeIn 1.2s;
      max-width: 1400px;
      margin: 0 auto 18px auto;
    }
    button { cursor:pointer; }
    /* Responsive */
    @media (max-width: 1100px) {
      main { max-width: 99vw; }
      footer { max-width: 99vw; }
    }
    @media (max-width: 900px) {
      aside { width: 98vw; border-radius: 18px 18px 0 0; }
      main { flex-direction: column; border-radius: 18px; }
      #map { min-height: 350px; border-radius: 0 0 18px 18px; }
    }
    @media (max-width: 600px) {
      .login-box { max-width: 98vw; padding: 1.2em 2vw 1.2em 2vw;}
      .login-box h2 { font-size: 1.1rem;}
      .login-box img { width: 54px;}
      aside { padding: 1em 2vw 1em 2vw; }
      #map { min-height: 220px; }
      main { border-radius: 0; }
      footer { border-radius: 0; }
    }
  </style>
</head>
<body>
<?php if (!$isLoggedIn): ?>
  <!-- LOGIN PAGE -->
  <div class="login-bg-anim">
    <svg class="waves" viewBox="0 0 1440 140" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path fill="#48cae4" fill-opacity="0.35" d="M0,80 C360,120 1080,0 1440,80 L1440,140 L0,140 Z"></path>
      <path fill="#00b4d8" fill-opacity="0.18" d="M0,100 C400,140 1040,20 1440,100 L1440,140 L0,140 Z"></path>
      <path fill="#0077b6" fill-opacity="0.12" d="M0,140 C480,160 960,40 1440,140 L1440,140 L0,140 Z"></path>
    </svg>
  </div>
  <div class="login-box">
    <img src="stations/logo-bmkg.webp" alt="BMKG Logo">
    <h2>🔑 Login BMKG Map</h2>
    <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required autofocus>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
<?php else: ?>
  <!-- DASHBOARD -->
  <header>
    <h1>🌐 BMKG STATIONS</h1>
    <nav>
      <a href="stations/index.php">📍 Stasiun</a>
      <!-- <a href="earthquakes/index.php">🌋 Gempa</a> -->
    </nav>
    <form method="post" style="margin:0;">
      <button type="submit" name="logout">Logout</button>
    </form>
  </header>

  <main>
    <aside>
      <div class="card">
        <h2>Layer</h2>
        <label><input type="checkbox" id="toggleStations" checked> Stasiun BMKG</label>
      </div>

      <div class="card">
        <h2>Pindah Lokasi</h2>
        <form id="gotoForm">
          <input type="text" id="latInput" placeholder="Lat (contoh: -1.61)" required>
          <input type="text" id="lonInput" placeholder="Lon (contoh: 103.61)" required>
          <button type="submit">Pergi</button>
        </form>
      </div>

      <div class="card">
        <h2>Panduan</h2>
        <ol>
          <li>Gunakan kotak lon/lat untuk pindah lokasi peta.</li>
          <li>Kelola data di menu <b>Stasiun</b>.</li>
          <li>Data CRUD akan tampil langsung di peta.</li>
        </ol>
      </div>
    </aside>
    <section id="map"></section>
  </main>
  <footer>
    Terakhir dimuat: <?= date("Y-m-d H:i:s") ?> WIB | Login sebagai: <b><?= htmlspecialchars($_SESSION['user']) ?></b>
  </footer>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    // kecil helper untuk escape HTML di popup (menghindari XSS)
    function escapeHtml(str) {
      if (str === null || str === undefined) return '';
      return String(str).replace(/[&<>"'`=\/]/g, function(s) {
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'}[s];
      });
    }

    const map = L.map('map', { center: [-1.61, 103.61], zoom: 8 });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

    const stationsLayer = L.layerGroup().addTo(map);

    // Aman: baca status dari property jika ada, kalau tidak fallback
    function getStatus(feature) {
      const p = (feature && feature.properties) ? feature.properties : {};
      if (p.status) return p.status;
      return (Math.random() > 0.8 ? 'problem' : 'safe'); // demo fallback
    }

    async function loadStations() {
      try {
        const res = await fetch('api/stations.php');
        if (!res.ok) throw new Error('HTTP error ' + res.status);
        const data = await res.json();

        stationsLayer.clearLayers();

        if (!data || !Array.isArray(data.features)) {
          console.warn('API stations returned invalid format', data);
          return;
        }

        data.features.forEach(f => {
          // safety checks
          if (!f || !f.geometry || !Array.isArray(f.geometry.coordinates) || f.geometry.coordinates.length < 2) return;
          const [lon, lat] = f.geometry.coordinates;
          if (!isFinite(lat) || !isFinite(lon)) return;

          const p = f.properties || {};
          const name = p.name || '-';
          const type = p.type || '-';
          const province = p.province || '-';
          const id = (typeof p.id !== 'undefined') ? p.id : null;

          const status = getStatus(f);
          const color = status === 'problem' ? 'red' : 'green';
          const editButton = id ? `<div style="margin-top:8px;"><button onclick="window.location.href='stations/edit.php?id=${encodeURIComponent(id)}'" style="padding:6px 10px;border-radius:4px;border:none;background:#007bff;color:#fff;cursor:pointer">✏️ Edit</button></div>` : '';

          const popup = `
            <div style="font-size:14px">
              <strong>${escapeHtml(name)}</strong><br/>
              ${escapeHtml(type)} - ${escapeHtml(province)}<br/>
              Status: <b style="color:${color}">${status === 'problem' ? 'Ada Problem' : 'Aman'}</b>
              ${editButton}
            </div>
          `;

          // gunakan circle untuk area (radius contoh), atau marker jika mau
          const layer = L.circle([lat, lon], {
            radius: 12000,
            color: color,
            fillColor: color,
            fillOpacity: 0.35,
            weight: 2
          }).bindPopup(popup);

          stationsLayer.addLayer(layer);
        });

      } catch (err) {
        console.error('Gagal memuat stations:', err);
        // jangan spam alert, cukup console + notifikasi kecil
      }
    }

    document.getElementById('toggleStations').onchange = e =>
      e.target.checked ? map.addLayer(stationsLayer) : map.removeLayer(stationsLayer);

    document.getElementById('gotoForm').addEventListener('submit', e => {
      e.preventDefault();
      const lat = parseFloat(document.getElementById('latInput').value);
      const lon = parseFloat(document.getElementById('lonInput').value);
      if (Number.isFinite(lat) && Number.isFinite(lon)) {
        map.setView([lat, lon], 12);
      } else {
        alert("Koordinat tidak valid!");
      }
    });

    // muat data saat halaman siap
    loadStations();
  </script>
<?php endif; ?>
</body>
</html>