<?php
require 'auth.php';
require '../config.php';

// Ambil statistik partisipasi pemilih secara real-time
$total_pemilih = 0;
$sudah_memilih = 0;

$q_total = $conn->query("SELECT COUNT(*) AS total FROM siswa");
if ($q_total) {
    $total_pemilih = (int) $q_total->fetch_assoc()['total'];
}

$q_sudah = $conn->query("SELECT COUNT(*) AS sudah FROM siswa WHERE sudah_voting = 1 OR status_vote = 'sudah'");
if ($q_sudah) {
    $sudah_memilih = (int) $q_sudah->fetch_assoc()['sudah'];
}

$persentase = $total_pemilih > 0 ? round(($sudah_memilih / $total_pemilih) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mulai Pengumuman | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
    background: radial-gradient(circle at center, #065f46 0%, #022c22 70%, #011a14 100%);
    color: #ffffff;
    min-height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
    overflow: hidden;
    padding: 20px;
  }

  /* Efek Pola & Cahaya Panggung */
  body::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
    background-size: 32px 32px;
    pointer-events: none;
  }

  .glow-orb {
    position: absolute;
    width: 520px;
    height: 520px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(234, 179, 8, 0.16) 0%, transparent 70%);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
    animation: breathe 4s ease-in-out infinite;
  }

  /* Navigasi Atas (Kembali & Fullscreen Proyektor) */
  .top-controls {
    position: absolute;
    top: 24px;
    left: 24px;
    right: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 20;
  }

  .btn-glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    border-radius: 50px;
    padding: 8px 18px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .btn-glass:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
  }

  /* Konten Utama */
  .stage-container {
    position: relative;
    z-index: 10;
    max-width: 780px;
    width: 100%;
    animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
  }

  .logo-badge {
    width: 96px;
    height: 96px;
    background: #ffffff;
    border-radius: 50%;
    padding: 8px;
    margin: 0 auto 20px auto;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35), 0 0 0 6px rgba(234, 179, 8, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .logo-badge img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 50%;
  }

  .event-pill {
    display: inline-block;
    background: rgba(234, 179, 8, 0.16);
    border: 1px solid rgba(234, 179, 8, 0.45);
    color: #fde047;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 6px 18px;
    border-radius: 50px;
    margin-bottom: 18px;
  }

  .main-headline {
    font-size: clamp(2.2rem, 5vw, 3.6rem);
    font-weight: 900;
    letter-spacing: -1px;
    line-height: 1.15;
    margin-bottom: 14px;
    text-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
  }

  .main-headline span {
    background: linear-gradient(90deg, #bef264, #fde047);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .sub-headline {
    color: #cbd5e1;
    font-size: 1.05rem;
    max-width: 560px;
    margin: 0 auto 32px auto;
  }

  /* Kartu Statistik Suara Masuk */
  .stats-bar {
    display: inline-flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 16px;
    background: rgba(2, 44, 34, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    padding: 14px 28px;
    border-radius: 20px;
    margin-bottom: 38px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
  }

  .stat-item {
    padding: 0 14px;
    border-right: 1px solid rgba(255, 255, 255, 0.15);
  }

  .stat-item:last-child {
    border-right: none;
  }

  .stat-value {
    font-size: 1.35rem;
    font-weight: 800;
    color: #fde047;
    line-height: 1.2;
  }

  .stat-label {
    font-size: 0.75rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* Tombol Utama Mulai Pengumuman */
  .btn-reveal {
    background: linear-gradient(135deg, #eab308 0%, #f59e0b 50%, #d97706 100%);
    color: #022c22;
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    padding: 18px 46px;
    border-radius: 50px;
    border: none;
    box-shadow: 0 12px 35px rgba(234, 179, 8, 0.45);
    transition: all 0.25s ease;
    animation: pulseGold 2.2s infinite;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
  }

  .btn-reveal:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 18px 42px rgba(234, 179, 8, 0.65);
    color: #022c22;
  }

  /* Overlay Hitung Mundur (Countdown) */
  .countdown-overlay {
    position: fixed;
    inset: 0;
    background: radial-gradient(circle at center, #065f46 0%, #022c22 100%);
    z-index: 9999;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }

  .countdown-number {
    font-size: 9rem;
    font-weight: 900;
    background: linear-gradient(180deg, #ffffff 0%, #fde047 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1;
    animation: zoomCount 0.9s ease-out infinite;
  }

  .countdown-text {
    font-size: 1.2rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #bef264;
    margin-top: 16px;
  }

  @keyframes pulseGold {
    0% { box-shadow: 0 0 0 0 rgba(234, 179, 8, 0.6); }
    70% { box-shadow: 0 0 0 22px rgba(234, 179, 8, 0); }
    100% { box-shadow: 0 0 0 0 rgba(234, 179, 8, 0); }
  }

  @keyframes breathe {
    0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
    50% { transform: translate(-50%, -50%) scale(1.15); opacity: 1; }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes zoomCount {
    0% { transform: scale(0.5); opacity: 0; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); opacity: 0.9; }
  }
</style>
</head>
<body>

<div class="glow-orb"></div>

<!-- Kontrol Atas -->
<div class="top-controls">
  <a href="dashboard.php" class="btn-glass">
    <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
  </a>
  <button type="button" class="btn-glass" onclick="toggleFullScreen()">
    <i class="bi bi-arrows-fullscreen me-1"></i> Layar Penuh Proyektor
  </button>
</div>

<!-- Konten Utama -->
<div class="stage-container">
  <div class="logo-badge">
    <img src="../assets/logo-sekolah.jpg" alt="Logo SMK Al-Ma'mun Sumedang" onerror="this.style.display='none'">
  </div>

  <div class="event-pill">
    <i class="bi bi-stars me-1"></i> Pemilihan Ketua & Wakil Ketua OSIS
  </div>

  <h1 class="main-headline">
    Siapakah <span>Pemimpin Baru</span><br>SMK Al-Ma'mun Sumedang?
  </h1>

  <p class="sub-headline">
    Pastikan tampilan layar proyektor sudah terlihat jelas oleh seluruh siswa dan panitia sebelum membuka hasil penghitungan suara.
  </p>

  <!-- Statistik Suara Masuk -->
  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-value"><?= number_format($sudah_memilih) ?></div>
      <div class="stat-label">Suara Masuk</div>
    </div>
    <div class="stat-item">
      <div class="stat-value"><?= number_format($total_pemilih) ?></div>
      <div class="stat-label">Total DPT</div>
    </div>
    <div class="stat-item">
      <div class="stat-value"><?= $persentase ?>%</div>
      <div class="stat-label">Partisipasi</div>
    </div>
  </div>

  <div>
    <button type="button" class="btn-reveal" onclick="mulaiHitungMundur()">
      <i class="bi bi-trophy-fill fs-4"></i>
      <span>MULAI PENGUMUMAN PEMENANG</span>
    </button>
  </div>
</div>

<!-- Overlay Hitung Mundur -->
<div class="countdown-overlay" id="countdownOverlay">
  <div class="countdown-number" id="countdownNumber">3</div>
  <div class="countdown-text">Membuka Kotak Suara Digital...</div>
</div>

<script>
  function toggleFullScreen() {
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen().catch(() => {});
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
      }
    }
  }

  function mulaiHitungMundur() {
    const overlay = document.getElementById('countdownOverlay');
    const numEl = document.getElementById('countdownNumber');
    let count = 3;

    overlay.style.display = 'flex';
    numEl.textContent = count;

    const interval = setInterval(() => {
      count--;
      if (count > 0) {
        numEl.textContent = count;
      } else {
        clearInterval(interval);
        numEl.textContent = 'GO!';
        window.location.href = 'live_reveal.php';
      }
    }, 950);
  }
</script>

</body>
</html>