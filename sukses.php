<?php
date_default_timezone_set('Asia/Jakarta');
$waktu_vote = date('d M Y, H:i:s') . ' WIB';
$kode_ref = 'VOTE-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Voting Berhasil | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center;
    margin: 0;
    padding: 20px;
    overflow: hidden;
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 50%, #0f766e 100%);
    position: relative;
  }

  body::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
  }
  
  .card-sukses {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 44px 36px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
    text-align: center;
    max-width: 480px;
    width: 100%;
    animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    position: relative;
    overflow: hidden;
    z-index: 10;
  }

  /* Garis Aksen Hijau - Limau - Emas */
  .card-sukses::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 6px;
    background: linear-gradient(90deg, var(--primary-green), var(--accent-lime), var(--accent-gold));
  }

  .school-badge {
    display: inline-block;
    background-color: #ecfdf5;
    color: var(--primary-green);
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    padding: 4px 12px;
    border-radius: 50px;
    border: 1px solid #a7f3d0;
    margin-bottom: 18px;
    text-transform: uppercase;
  }

  /* Animasi Ikon Centang */
  .checkmark-circle {
    width: 96px;
    height: 96px;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px auto;
    animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    animation-delay: 0.2s;
    opacity: 0;
    transform: scale(0);
    box-shadow: 0 10px 25px rgba(5, 150, 105, 0.25);
  }
  
  .checkmark {
    font-size: 46px;
    color: var(--primary-green);
    line-height: 1;
  }

  h2 { 
    color: #0f172a; 
    font-weight: 800; 
    letter-spacing: -0.5px;
    margin-bottom: 8px; 
  }

  .desc-text { 
    color: #475569; 
    font-size: 0.92rem; 
    line-height: 1.6;
    margin-bottom: 22px; 
  }

  /* Kotak Bukti Sah */
  .receipt-box {
    background: #f8fafc;
    border: 1.5px dashed #cbd5e1;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 24px;
    font-size: 0.82rem;
    color: #334155;
  }

  .receipt-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 0;
  }
  
  .btn-kembali {
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%);
    color: #ffffff;
    border-radius: 12px;
    padding: 13px 28px;
    font-weight: 700;
    font-size: 0.95rem;
    border: none;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    box-shadow: 0 8px 20px rgba(6, 95, 70, 0.25);
  }

  .btn-kembali:hover { 
    background: linear-gradient(135deg, #047857 0%, #059669 100%); 
    color: #ffffff; 
    transform: translateY(-2px); 
    box-shadow: 0 12px 24px rgba(6, 95, 70, 0.35); 
  }

  .redirect-info {
    margin-top: 14px;
    font-size: 0.8rem;
    color: #64748b;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes popIn {
    to { opacity: 1; transform: scale(1); }
  }

  /* Confetti dengan palet hijau, emas, dan limau */
  .confetti {
    position: absolute;
    top: -20px;
    opacity: 0.85;
    animation: fall linear infinite;
    border-radius: 2px;
  }
  @keyframes fall {
    to { transform: translateY(105vh) rotate(720deg); }
  }
</style>
</head>
<body>

<!-- Confetti Elements -->
<div class="confetti" style="left: 12%; animation-duration: 3.2s; background: #84cc16; width: 9px; height: 14px;"></div>
<div class="confetti" style="left: 28%; animation-duration: 4.1s; background: #eab308; width: 11px; height: 11px; animation-delay: 0.8s;"></div>
<div class="confetti" style="left: 48%; animation-duration: 2.8s; background: #34d399; width: 8px; height: 8px; animation-delay: 0.4s;"></div>
<div class="confetti" style="left: 68%; animation-duration: 4.6s; background: #facc15; width: 14px; height: 9px;"></div>
<div class="confetti" style="left: 86%; animation-duration: 3.5s; background: #a3e635; width: 10px; height: 10px; animation-delay: 1.2s;"></div>
<div class="confetti" style="left: 20%; animation-duration: 4.4s; background: #fbbf24; width: 8px; height: 12px; animation-delay: 1.8s;"></div>
<div class="confetti" style="left: 78%; animation-duration: 2.6s; background: #10b981; width: 12px; height: 8px; animation-delay: 0.6s;"></div>

<div class="card-sukses">
  <span class="school-badge">SMK Al-Ma'mun Sumedang</span>

  <div class="checkmark-circle">
    <i class="bi bi-check-lg checkmark"></i>
  </div>

  <h2>Terima Kasih!</h2>
  <p class="desc-text">
    Suara Anda telah berhasil dicatat dan dienkripsi ke dalam sistem. Satu suara Anda sangat berarti bagi kemajuan OSIS sekolah kita.
  </p>

  <!-- Bukti Partisipasi Sah -->
  <div class="receipt-box">
    <div class="receipt-row">
      <span class="text-muted">Status Suara</span>
      <span class="badge bg-success-subtle text-success border border-success-subtle">
        <i class="bi bi-shield-check me-1"></i>Sah & Tersimpan
      </span>
    </div>
    <div class="receipt-row">
      <span class="text-muted">Waktu Pilih</span>
      <strong class="text-dark"><?= $waktu_vote ?></strong>
    </div>
    <div class="receipt-row">
      <span class="text-muted">Kode Referensi</span>
      <code class="text-success fw-bold"><?= $kode_ref ?></code>
    </div>
  </div>
  
  <a href="index.php" class="btn-kembali">
    <i class="bi bi-arrow-left-circle"></i>
    <span>Kembali ke Halaman Login</span>
  </a>

  <div class="redirect-info">
    Otomatis kembali ke halaman awal dalam <strong id="countdown" class="text-success">8</strong> detik...
  </div>
</div>

<script>
  let seconds = 8;
  const countdownEl = document.getElementById('countdown');
  const timer = setInterval(() => {
    seconds--;
    countdownEl.textContent = seconds;
    if (seconds <= 0) {
      clearInterval(timer);
      window.location.href = 'index.php';
    }
  }, 1000);
</script>

</body>
</html>