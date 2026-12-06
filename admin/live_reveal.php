<?php
require 'auth.php';
require '../config.php';

// Ambil pemenang Ketua (Urut suara terbanyak)
$ketua = $conn->query("
  SELECT c.nama, c.foto, c.visi_misi, COUNT(v.id) as suara
  FROM calon c LEFT JOIN votes v ON v.calon_id = c.id
  WHERE c.jabatan = 'ketua'
  GROUP BY c.id ORDER BY suara DESC LIMIT 1
")->fetch_assoc();

// Ambil pemenang Wakil (Urut suara terbanyak)
$wakil = $conn->query("
  SELECT c.nama, c.foto, c.visi_misi, COUNT(v.id) as suara
  FROM calon c LEFT JOIN votes v ON v.calon_id = c.id
  WHERE c.jabatan = 'wakil'
  GROUP BY c.id ORDER BY suara DESC LIMIT 1
")->fetch_assoc();

// Cek ketersediaan foto Ketua & Wakil
$fotoKetuaPath = '../uploads/' . ($ketua['foto'] ?? '');
$hasFotoKetua = !empty($ketua['foto']) && file_exists($fotoKetuaPath);
$inisialKetua = strtoupper(substr(trim($ketua['nama'] ?? 'K'), 0, 2));

$fotoWakilPath = '../uploads/' . ($wakil['foto'] ?? '');
$hasFotoWakil = !empty($wakil['foto']) && file_exists($fotoWakilPath);
$inisialWakil = strtoupper(substr(trim($wakil['nama'] ?? 'W'), 0, 2));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pengumuman Pemenang | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<style>
  :root {
    --primary-green: #065f46;
    --dark-green: #022c22;
    --emerald: #059669;
    --accent-lime: #84cc16;
    --accent-gold: #eab308;
  }

  body { 
    font-family: 'Plus Jakarta Sans', sans-serif; 
    background: radial-gradient(circle at center, #065f46 0%, #022c22 72%, #011a14 100%); 
    color: #ffffff; 
    min-height: 100vh; 
    margin: 0; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    flex-direction: column; 
    padding: 28px 16px;
    position: relative;
    overflow-x: hidden;
  }

  body::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
    background-size: 32px 32px;
    pointer-events: none;
  }

  /* TOMBOL KONTROL AUDIO POJOK KANAN ATAS */
  .btn-audio {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    border-radius: 50px;
    padding: 8px 18px;
    font-size: 0.85rem;
    font-weight: 700;
    backdrop-filter: blur(8px);
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .btn-audio:hover {
    background: rgba(234, 179, 8, 0.25);
    border-color: #fde047;
  }
  
  /* LAYAR LOADING KETEGANGAN */
  #loading-screen { 
    text-align: center; 
    position: relative;
    z-index: 10;
  }

  .spinner { 
    width: 96px; 
    height: 96px; 
    border: 8px solid rgba(255, 255, 255, 0.12); 
    border-top: 8px solid var(--accent-gold); 
    border-right: 8px solid var(--accent-lime);
    border-radius: 50%; 
    animation: spin 1s linear infinite; 
    margin: 0 auto 24px auto; 
    box-shadow: 0 0 30px rgba(234, 179, 8, 0.25);
  }

  @keyframes spin { 
    0% { transform: rotate(0deg); } 
    100% { transform: rotate(360deg); } 
  }

  .teks-tegang { 
    font-size: 1.85rem; 
    font-weight: 800; 
    color: #fef08a;
    animation: blink 0.9s infinite alternate; 
  }

  @keyframes blink { 
    from { opacity: 0.55; transform: scale(0.98); } 
    to { opacity: 1; transform: scale(1); } 
  }

  /* LAYAR PEMENANG */
  #winner-screen { 
    display: none; 
    text-align: center; 
    animation: zoomIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
    width: 100%; 
    max-width: 1020px; 
    position: relative;
    z-index: 10;
  }

  @keyframes zoomIn { 
    from { transform: scale(0.85); opacity: 0; } 
    to { transform: scale(1); opacity: 1; } 
  }

  .school-header {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 6px 18px;
    border-radius: 50px;
    margin-bottom: 14px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #bef264;
  }

  .school-header img {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ffffff;
    padding: 2px;
    object-fit: contain;
  }

  .main-title {
    font-weight: 900;
    font-size: clamp(2rem, 4.5vw, 3.2rem);
    letter-spacing: -0.5px;
    margin-bottom: 32px;
    text-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
  }
  
  .winner-card { 
    background: rgba(2, 44, 34, 0.72); 
    border: 2px solid rgba(234, 179, 8, 0.45); 
    border-radius: 24px; 
    padding: 26px 22px; 
    backdrop-filter: blur(14px); 
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), 0 0 35px rgba(234, 179, 8, 0.18); 
    height: 100%;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .winner-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 5px;
    background: linear-gradient(90deg, var(--accent-lime), var(--accent-gold), var(--accent-lime));
  }

  .winner-card:hover { 
    transform: translateY(-5px);
    box-shadow: 0 24px 55px rgba(0, 0, 0, 0.45), 0 0 45px rgba(234, 179, 8, 0.4); 
    border-color: #fde047; 
  }
  
/* FOTO / AVATAR PEMENANG (PAS FOTO POTRET 3:4 DI TENGAH KARTU) */
  .winner-media {
    width: 100%;
    max-width: 235px; /* Lebar dibatasi agar proporsional dengan tinggi 3:4 */
    aspect-ratio: 3 / 4; /* Bentuk tegak lurus seperti pas foto */
    border-radius: 18px;
    border: 3px solid var(--accent-gold);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
    margin: 16px auto 18px auto; /* 'auto' menempatkan bingkai tepat di tengah */
    overflow: hidden;
    background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .winner-img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
    object-position: center 12%; /* Kepala, peci, kerudung, dan pose tangan masuk utuh */
  }

  .winner-avatar {
    width: 104px;
    height: 104px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fef08a 0%, #eab308 100%);
    color: #022c22;
    font-size: 2.4rem;
    font-weight: 900;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 8px rgba(234, 179, 8, 0.2);
  }
  
  .winner-title { 
    color: #fde047; 
    font-size: 0.9rem; 
    font-weight: 800; 
    text-transform: uppercase; 
    letter-spacing: 1.8px; 
  }

  .winner-name { 
    font-size: 1.95rem; 
    font-weight: 900; 
    margin-top: 4px; 
    background: linear-gradient(180deg, #ffffff 0%, #dcfce7 100%); 
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
    line-height: 1.2;
  }

  .winner-votes { 
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(132, 204, 22, 0.18);
    border: 1px solid rgba(132, 204, 22, 0.45);
    color: #bef264; 
    font-size: 1.15rem; 
    margin-top: 12px; 
    padding: 6px 18px;
    border-radius: 50px;
    font-weight: 800;
  }
  
  /* VISI MISI */
  .winner-vm { 
    font-size: 0.88rem; 
    color: #e2e8f0; 
    margin-top: 16px; 
    font-style: italic; 
    background: rgba(0, 0, 0, 0.28); 
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 14px 16px; 
    border-radius: 14px; 
    min-height: 88px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .btn-dashboard {
    background: rgba(255, 255, 255, 0.12);
    border: 1.5px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    border-radius: 50px;
    padding: 12px 32px;
    font-weight: 700;
    transition: all 0.25s ease;
  }

  .btn-dashboard:hover {
    background: #eab308;
    border-color: #eab308;
    color: #022c22;
    transform: translateY(-2px);
  }
</style>
</head>
<body>

<!-- AUDIO KEMENANGAN -->
<audio id="audioKemenangan" preload="auto">
  <source src="../assets/kemenangan.mp3" type="audio/mpeg">
</audio>

<!-- TOMBOL KONTROL SUARA -->
<button type="button" id="btnAudioToggle" class="btn-audio" onclick="toggleAudio()">
  <i class="bi bi-volume-up-fill me-1"></i> Suara: Klik Layar / Aktif
</button>

<!-- LAYAR 1: LOADING KETEGANGAN (15 DETIK) -->
<div id="loading-screen">
  <div class="spinner"></div>
  <div class="teks-tegang" id="teks-tegang">Menghitung seluruh surat suara masuk...</div>
  <p class="text-white-50 small mt-2">SMK Al-Ma'mun Sumedang • Klik layar sekali untuk membuka izin audio</p>
</div>

<!-- LAYAR 2: PEMENANG -->
<div id="winner-screen">
  <div class="school-header">
    <img src="../assets/logo-sekolah.jpg" alt="Logo" onerror="this.style.display='none'">
    <span>SMK Al-Ma'mun Sumedang</span>
  </div>

  <h1 class="main-title">🎉 SELAMAT KEPADA 🎉</h1>
  
  <div class="row justify-content-center g-4 px-2">
    <!-- KETUA -->
    <div class="col-12 col-md-5">
      <div class="winner-card">
        <div class="winner-title"><i class="bi bi-award-fill me-1"></i> Ketua OSIS Terpilih</div>
        
        <div class="winner-media">
          <?php if ($hasFotoKetua): ?>
            <img src="<?= htmlspecialchars($fotoKetuaPath) ?>" class="winner-img" alt="Ketua">
          <?php else: ?>
            <div class="winner-avatar"><?= htmlspecialchars($inisialKetua) ?></div>
          <?php endif; ?>
        </div>

        <div class="winner-name"><?= htmlspecialchars($ketua['nama'] ?? '-') ?></div>
        <div class="winner-votes">🏆 <?= (int)($ketua['suara'] ?? 0) ?> Suara</div>
        <div class="winner-vm">"<?= nl2br(htmlspecialchars($ketua['visi_misi'] ?? '-')) ?>"</div>
      </div>
    </div>

    <!-- WAKIL -->
    <div class="col-12 col-md-5">
      <div class="winner-card">
        <div class="winner-title"><i class="bi bi-award-fill me-1"></i> Wakil Ketua Terpilih</div>
        
        <div class="winner-media">
          <?php if ($hasFotoWakil): ?>
            <img src="<?= htmlspecialchars($fotoWakilPath) ?>" class="winner-img" alt="Wakil">
          <?php else: ?>
            <div class="winner-avatar"><?= htmlspecialchars($inisialWakil) ?></div>
          <?php endif; ?>
        </div>

        <div class="winner-name"><?= htmlspecialchars($wakil['nama'] ?? '-') ?></div>
        <div class="winner-votes">🏆 <?= (int)($wakil['suara'] ?? 0) ?> Suara</div>
        <div class="winner-vm">"<?= nl2br(htmlspecialchars($wakil['visi_misi'] ?? '-')) ?>"</div>
      </div>
    </div>
  </div>

  <div class="mt-4 pt-2 d-flex justify-content-center gap-3 flex-wrap">
    <button type="button" class="btn btn-dashboard" onclick="tembakConfetti(); putarSuaraKemenangan();">
      <i class="bi bi-stars me-1"></i> Rayakan Lagi
    </button>
    <a href="dashboard.php" class="btn btn-dashboard">
      <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard
    </a>
  </div>
</div>

<!-- SCRIPT ANIMASI & AUDIO 15 DETIK -->
<script>
  const teks = [
    "Menghitung seluruh surat suara masuk...",
    "Memverifikasi keabsahan data pemilih...",
    "Mengunci rekapitulasi akhir OSIS...",
    "Menyiapkan hasil perolehan terbanyak...",
    "Siapakah Ketua & Wakil OSIS terpilih? 🤔"
  ];

  let i = 0;
  let audioMuted = false;
  let audioUnlocked = false;
  const teksElement = document.getElementById('teks-tegang');
  const audioEl = document.getElementById('audioKemenangan');
  const btnAudio = document.getElementById('btnAudioToggle');

  // Buka kunci audio browser begitu operator mengklik layar/tombol saat loading
  function bukaKunciAudio() {
    if (!audioUnlocked && !audioMuted) {
      audioEl.play().then(() => {
        audioEl.pause();
        audioEl.currentTime = 0;
        audioUnlocked = true;
        btnAudio.innerHTML = '<i class="bi bi-volume-up-fill me-1"></i> Suara: Siap';
      }).catch(() => {});
    }
  }

  document.addEventListener('click', bukaKunciAudio, { once: true });

  function toggleAudio() {
    audioMuted = !audioMuted;
    audioEl.muted = audioMuted;
    if (audioMuted) {
      audioEl.pause();
      btnAudio.innerHTML = '<i class="bi bi-volume-mute-fill me-1"></i> Suara: Mati';
    } else {
      bukaKunciAudio();
      btnAudio.innerHTML = '<i class="bi bi-volume-up-fill me-1"></i> Suara: Siap';
    }
  }

  function putarSuaraKemenangan() {
    if (!audioMuted) {
      audioEl.currentTime = 0;
      audioEl.volume = 1.0;
      audioEl.play().catch(err => {
        console.warn("Klik tombol Rayakan Lagi untuk memutar suara:", err);
      });
    }
  }

  // Ganti kalimat setiap 3 detik (5 kalimat x 3 detik = 15 detik)
  const intervalTeks = setInterval(() => {
    i++;
    if (i < teks.length) {
      teksElement.innerText = teks[i];
    }
  }, 3000);

  function tembakConfetti() {
    const duration = 5 * 1000;
    const animationEnd = Date.now() + duration;
    const schoolColors = ['#84cc16', '#eab308', '#10b981', '#fef08a', '#ffffff'];
    const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 999, colors: schoolColors };

    function randomInRange(min, max) {
      return Math.random() * (max - min) + min;
    }

    const interval = setInterval(function() {
      const timeLeft = animationEnd - Date.now();
      if (timeLeft <= 0) {
        return clearInterval(interval);
      }
      const particleCount = 50 * (timeLeft / duration);
      confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
      confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
    }, 250);
  }

  // Tampilkan pemenang + putar suara setelah 15 detik
  setTimeout(() => {
    clearInterval(intervalTeks);
    document.getElementById('loading-screen').style.display = 'none';
    
    const winnerScreen = document.getElementById('winner-screen');
    winnerScreen.style.display = 'block';

    putarSuaraKemenangan();
    tembakConfetti();
  }, 15000);
</script>

</body>
</html>