<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>E-Voting OSIS | SMK Al-Ma'mun Sumedang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --primary-green: #065f46;
    --dark-green: #022c22;
    --accent-lime: #84cc16;
    --accent-gold: #eab308;
  }

  body { 
    font-family: 'Plus Jakarta Sans', sans-serif; 
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center;
    padding: 20px;
    background: linear-gradient(135deg, #022c22 0%, #065f46 50%, #0f766e 100%);
    position: relative;
    overflow-x: hidden;
  }

  /* Dekorasi Latar Geometris Halus */
  body::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
  }

  .card-login { 
    border: 1px solid rgba(255, 255, 255, 0.2); 
    border-radius: 24px; 
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45); 
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(16px);
    opacity: 0;
    transform: translateY(24px);
    animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    position: relative;
    overflow: hidden;
  }

  /* Garis Aksen Warna Identitas Sekolah di Atas Kartu */
  .card-login::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 6px;
    background: linear-gradient(90deg, var(--primary-green), var(--accent-lime), var(--accent-gold));
  }

  .logo-wrapper {
    width: 96px;
    height: 96px;
    margin: 0 auto 16px;
    padding: 6px;
    background: #ffffff;
    border-radius: 50%;
    box-shadow: 0 8px 20px rgba(6, 95, 70, 0.15);
    border: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .logo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 50%;
  }

  .school-badge {
    display: inline-block;
    background-color: #ecfdf5;
    color: var(--primary-green);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    padding: 5px 14px;
    border-radius: 50px;
    border: 1px solid #a7f3d0;
    margin-bottom: 10px;
    text-transform: uppercase;
  }

  .title-main {
    color: #0f172a;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-bottom: 4px;
  }

  .form-label {
    font-size: 0.85rem;
    color: #334155;
    margin-bottom: 6px;
  }

  .input-group-text {
    background-color: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-right: none;
    color: #64748b;
    border-radius: 12px 0 0 12px;
    padding-left: 14px;
    padding-right: 12px;
  }

  .form-control { 
    border-radius: 0 12px 12px 0; 
    padding: 12px 14px; 
    border: 1.5px solid #e2e8f0; 
    border-left: none;
    background: #f8fafc; 
    font-size: 0.95rem;
    color: #0f172a;
    transition: all 0.2s ease;
  }

  .form-control.with-toggle {
    border-right: none;
    border-radius: 0;
  }

  .btn-toggle-pass {
    background-color: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-left: none;
    border-radius: 0 12px 12px 0;
    color: #64748b;
    padding: 0 14px;
    transition: color 0.2s;
  }

  .btn-toggle-pass:hover {
    color: var(--primary-green);
  }

  .input-group:focus-within .input-group-text,
  .input-group:focus-within .form-control,
  .input-group:focus-within .btn-toggle-pass {
    background-color: #ffffff;
    border-color: var(--primary-green);
  }

  .input-group:focus-within {
    box-shadow: 0 0 0 4px rgba(6, 95, 70, 0.12);
    border-radius: 12px;
  }

  .form-control:focus {
    box-shadow: none;
  }

  .btn-vote { 
    background: linear-gradient(135deg, #065f46 0%, #047857 100%); 
    border: none; 
    border-radius: 12px; 
    padding: 13px; 
    font-weight: 700; 
    font-size: 0.95rem;
    letter-spacing: 0.3px;
    color: #ffffff;
    box-shadow: 0 8px 20px rgba(6, 95, 70, 0.25);
    transition: all 0.25s ease; 
  }

  .btn-vote:hover { 
    background: linear-gradient(135deg, #047857 0%, #059669 100%); 
    transform: translateY(-2px); 
    box-shadow: 0 12px 24px rgba(6, 95, 70, 0.35); 
    color: #ffffff;
  }

  .btn-vote:active {
    transform: translateY(0);
  }

  .footer-note {
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
    margin-top: 20px;
  }

  @keyframes slideUpFade { 
    to { opacity: 1; transform: translateY(0); } 
  }
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
      <div class="card card-login p-4 p-md-5">
        <div class="text-center mb-4">
          <div class="logo-wrapper">
            <!-- Pastikan file logo-sekolah.png berada di dalam folder osis/ -->
            <img src="assets/logo-sekolah.jpg" alt="Logo SMK Al-Ma'mun Sumedang">
          </div>
          <span class="school-badge">SMK Al-Ma'mun Sumedang</span>
          <h3 class="title-main">E-VOTING OSIS</h3>
          <p class="text-muted small mb-0">Pemilihan Ketua & Wakil Ketua OSIS</p>
        </div>
        
        <form action="proses_login.php" method="POST" autocomplete="off">
          <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Lengkap Pemilih</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: ABDUL HADI" required>
            </div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Password / Token</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
              <input type="password" id="password" name="password" class="form-control with-toggle" placeholder="Masukkan password Anda" required>
              <button type="button" class="btn-toggle-pass" id="togglePassword" title="Lihat/Sembunyikan Password">
                <i class="bi bi-eye-slash" id="toggleIcon"></i>
              </button>
            </div>
          </div>

          <button type="submit" name="login" class="btn btn-vote w-100 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-arrow-in-right fs-5"></i>
            <span>Masuk ke Bilik Suara</span>
          </button>

          <div class="footer-note text-center">
            <small class="text-muted d-flex align-items-center justify-content-center gap-1">
              <i class="bi bi-info-circle text-success"></i>
              <span>Kendala login? Hubungi panitia pemilihan.</span>
            </small>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  // Fitur Lihat / Sembunyikan Password
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');
  const toggleIcon = document.getElementById('toggleIcon');

  togglePassword.addEventListener('click', function () {
    const isPassword = passwordInput.getAttribute('type') === 'password';
    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
    toggleIcon.classList.toggle('bi-eye-slash', !isPassword);
    toggleIcon.classList.toggle('bi-eye', isPassword);
  });
</script>
</body>
</html>