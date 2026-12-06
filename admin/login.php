<?php
require_once __DIR__ . '/../config.php';

// Jika admin sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $q = $conn->query("SELECT * FROM admin WHERE username='" . $conn->real_escape_string($u) . "'");
    $a = $q ? $q->fetch_assoc() : null;
    if ($a && password_verify($p, $a['password'])) {
        $_SESSION['admin'] = $a['username'];
        header('Location: dashboard.php');
        exit;
    }
    $err = 'Username atau password admin salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Panitia & Admin | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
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
    background: radial-gradient(circle at top right, #0f766e 0%, var(--primary-green) 42%, var(--dark-green) 100%); 
    min-height: 100vh; 
    display: flex; 
    align-items: center;
    padding: 24px 12px;
    position: relative;
    overflow-x: hidden;
  }

  /* Dekorasi cahaya halus di latar */
  body::before {
    content: '';
    position: absolute;
    width: 380px;
    height: 380px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(132, 204, 22, 0.16) 0%, transparent 70%);
    top: -100px;
    left: -100px;
    pointer-events: none;
  }

  .card-login { 
    border: none; 
    border-radius: 24px; 
    box-shadow: 0 24px 50px rgba(2, 44, 34, 0.45); 
    background: #ffffff;
    overflow: hidden;
    position: relative;
    animation: fadeUp 0.5s ease-out;
  }

  .card-top-accent {
    height: 6px;
    width: 100%;
    background: linear-gradient(90deg, var(--primary-green), var(--accent-lime), var(--accent-gold));
  }

  .school-logo {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    object-fit: contain;
    background: #ffffff;
    padding: 5px;
    border: 2px solid #dcfce7;
    box-shadow: 0 6px 18px rgba(6, 95, 70, 0.15);
    margin-bottom: 14px;
  }

  .school-tag {
    display: inline-block;
    background: #ecfdf5;
    color: var(--primary-green);
    border: 1px solid #a7f3d0;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
    margin-bottom: 8px;
  }

  .form-label {
    font-size: 0.84rem;
    font-weight: 700;
    color: #334155;
  }

  .input-group-text {
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    border-right: none;
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
    color: var(--primary-green);
  }

  .form-control { 
    border-radius: 12px; 
    padding: 12px 14px; 
    background: #f8fafc; 
    border: 1.5px solid #cbd5e1;
    font-size: 0.94rem;
    color: #0f172a;
  }

  .input-group .form-control {
    border-left: none;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
  }

  .form-control:focus {
    background: #ffffff;
    border-color: var(--emerald);
    box-shadow: none;
  }

  .input-group:focus-within .input-group-text,
  .input-group:focus-within .btn-toggle-pass {
    border-color: var(--emerald);
    background: #ffffff;
  }

  .btn-toggle-pass {
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    border-left: none;
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
    color: #64748b;
  }

  .btn-login { 
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%); 
    border: none; 
    border-radius: 12px; 
    padding: 13px; 
    font-weight: 700; 
    font-size: 0.98rem;
    color: #ffffff;
    box-shadow: 0 8px 20px rgba(6, 95, 70, 0.3);
    transition: all 0.25s ease;
  }

  .btn-login:hover { 
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(6, 95, 70, 0.38);
    color: #ffffff;
  }

  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #64748b;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
  }

  .back-link:hover {
    color: var(--primary-green);
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">
      <div class="card card-login">
        <div class="card-top-accent"></div>
        
        <div class="p-4 p-md-5">
          <div class="text-center mb-4">
            <img src="../assets/logo-sekolah.jpg" alt="Logo SMK Al-Ma'mun" class="school-logo" onerror="this.style.display='none'">
            <div><span class="school-tag">SMK Al-Ma'mun Sumedang</span></div>
            <h4 class="fw-bold text-dark mb-1">Panel Panitia & Admin</h4>
            <p class="text-muted small mb-0">Masuk untuk mengelola E-Voting OSIS</p>
          </div>

          <?php if ($err): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 rounded-3 small border-0 mb-3">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <span><?= htmlspecialchars($err) ?></span>
            </div>
          <?php endif; ?>

          <form method="POST" autocomplete="off">
            <div class="mb-3">
              <label class="form-label">Username Admin</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                <input type="password" name="password" id="adminPass" class="form-control" style="border-right: none; border-top-right-radius: 0; border-bottom-right-radius: 0;" placeholder="Masukkan password" required>
                <button type="button" class="btn btn-toggle-pass px-3" onclick="togglePass()" title="Lihat / Sembunyikan Password">
                  <i class="bi bi-eye-fill" id="eyeIcon"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-4">
              <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
            </button>

            <div class="text-center pt-2 border-top">
              <a href="../index.php" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke Halaman Pemilih
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function togglePass() {
    const input = document.getElementById('adminPass');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'bi bi-eye-slash-fill';
    } else {
      input.type = 'password';
      icon.className = 'bi bi-eye-fill';
    }
  }
</script>
</body>
</html>