<?php
require 'auth.php';

// Hapus Siswa & Suara Terkait
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM votes WHERE siswa_id=$id");
    $conn->query("DELETE FROM siswa WHERE id=$id");
    header('Location: siswa.php?msg=deleted');
    exit;
}

// Tambah / Edit Siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $kelas = $conn->real_escape_string(trim($_POST['kelas']));
    $password = $conn->real_escape_string(trim($_POST['password']));

    if ($id) {
        $conn->query("UPDATE siswa SET nama='$nama', kelas='$kelas', password='$password' WHERE id=$id");
        header('Location: siswa.php?msg=updated');
    } else {
        $conn->query("INSERT INTO siswa (nama, kelas, password) VALUES ('$nama','$kelas','$password')");
        header('Location: siswa.php?msg=added');
    }
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM siswa WHERE id=" . intval($_GET['edit']))->fetch_assoc();
}

$list = $conn->query("SELECT * FROM siswa ORDER BY kelas ASC, nama ASC");
$totalSiswa = $list ? $list->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Pemilih | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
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
    background: #f1f5f9; 
    color: #0f172a;
    padding-bottom: 48px;
  }

  /* NAVBAR ADMIN IDENTITAS SEKOLAH */
  .navbar-admin { 
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 65%, #0f766e 100%); 
    box-shadow: 0 8px 24px rgba(2, 44, 34, 0.18); 
    padding: 14px 0;
    position: relative;
  }

  .navbar-admin::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; width: 100%; height: 4px;
    background: linear-gradient(90deg, var(--primary-green), var(--accent-lime), var(--accent-gold));
  }

  .brand-logo {
    width: 40px;
    height: 40px;
    background: #ffffff;
    border-radius: 50%;
    padding: 3px;
    object-fit: contain;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
  }

  .navbar-brand { 
    color: #ffffff !important; 
    font-weight: 800; 
    font-size: 1.05rem;
    line-height: 1.2;
  }

  .nav-link { 
    color: rgba(255, 255, 255, 0.88) !important; 
    font-weight: 600; 
    font-size: 0.9rem;
    padding: 8px 14px !important;
    border-radius: 10px;
    transition: all 0.2s ease;
  }

  .nav-link:hover, .nav-link.active { 
    color: #ffffff !important; 
    background: rgba(255, 255, 255, 0.14);
  }

  .nav-live {
    background: rgba(234, 179, 8, 0.2) !important;
    border: 1px solid rgba(253, 224, 71, 0.5);
    color: #fef08a !important;
    font-weight: 700 !important;
  }

  .nav-live:hover {
    background: #eab308 !important;
    color: #022c22 !important;
  }

  /* KARTU KONTEN */
  .card-custom { 
    border: 1px solid #e2e8f0; 
    border-radius: 20px; 
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); 
    background: #ffffff;
    overflow: hidden;
  }

  .card-header-custom { 
    background: #ffffff; 
    border-bottom: 1px solid #e2e8f0; 
    padding: 18px 24px;
    font-weight: 800; 
    font-size: 1rem;
    color: var(--dark-green); 
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
  }

  .form-label {
    font-size: 0.86rem;
    font-weight: 700;
    color: #334155;
  }

  .form-control { 
    border-radius: 12px; 
    padding: 11px 14px; 
    background: #f8fafc; 
    border: 1.5px solid #cbd5e1;
    font-size: 0.92rem;
  }

  .form-control:focus {
    background: #ffffff;
    border-color: var(--emerald);
    box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
  }

  .btn-save { 
    background: linear-gradient(135deg, var(--primary-green), var(--emerald)); 
    color: #ffffff; 
    border-radius: 12px; 
    font-weight: 700; 
    padding: 12px 24px; 
    border: none; 
    box-shadow: 0 6px 16px rgba(6, 95, 70, 0.25);
    transition: all 0.2s ease;
  }

  .btn-save:hover { 
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(6, 95, 70, 0.32);
    color: #ffffff; 
  }

  .btn-import {
    background: #ecfdf5;
    color: var(--primary-green);
    border: 1.5px solid #a7f3d0;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.84rem;
    padding: 7px 14px;
    transition: 0.2s;
  }

  .btn-import:hover {
    background: var(--primary-green);
    border-color: var(--primary-green);
    color: #ffffff;
  }

  /* TABEL */
  .table th { 
    background: #f8fafc; 
    color: #334155; 
    font-weight: 700; 
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-bottom: 2px solid #e2e8f0; 
    padding: 14px 16px;
    white-space: nowrap;
  }

  .table td {
    padding: 13px 16px;
    font-size: 0.9rem;
    border-bottom: 1px solid #f1f5f9;
  }

  .token-badge {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    background: #f0fdf4;
    color: #065f46;
    border: 1px solid #bbf7d0;
    padding: 4px 10px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
  }

  .btn-action {
    border-radius: 10px;
    padding: 6px 11px;
    font-weight: 600;
    font-size: 0.82rem;
  }

  .search-input {
    border-radius: 10px;
    border: 1.5px solid #cbd5e1;
    font-size: 0.86rem;
    padding: 7px 14px;
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-admin mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <img src="../assets/logo-sekolah.jpg" alt="Logo" class="brand-logo" onerror="this.style.display='none'">
      <div>
        <span class="d-block" style="font-size: 0.7rem; color: #bef264; letter-spacing: 0.6px; text-transform: uppercase;">SMK Al-Ma'mun Sumedang</span>
        <span>Admin E-Voting OSIS</span>
      </div>
    </a>

    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
      <i class="bi bi-list fs-2"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">
        <li class="nav-item">
          <a class="nav-link nav-live" href="pengumuman.php"><i class="bi bi-broadcast me-1"></i> Live Pengumuman</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php"><i class="bi bi-bar-chart-fill me-1"></i> Hasil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="calon.php"><i class="bi bi-people-fill me-1"></i> Calon</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="siswa.php"><i class="bi bi-mortarboard-fill me-1"></i> Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="export_excel.php"><i class="bi bi-file-earmark-excel-fill me-1"></i> Export</a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="nav-link fw-bold" href="logout.php" style="background: rgba(239, 68, 68, 0.18); color: #fecaca !important;" onclick="return confirm('Keluar dari panel admin?')">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">

  <?php if (isset($_GET['msg'])): ?>
    <?php
      $pesan = [
        'added' => 'Data pemilih baru berhasil ditambahkan.',
        'updated' => 'Perubahan data pemilih berhasil disimpan.',
        'deleted' => 'Data pemilih dan riwayat suaranya berhasil dihapus.'
      ][$_GET['msg']] ?? 'Perubahan berhasil disimpan.';
    ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> <?= $pesan ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- FORM INPUT / EDIT PEMILIH -->
    <div class="col-lg-4">
      <div class="card card-custom">
        <div class="card-header-custom">
          <span>
            <i class="bi <?= $edit ? 'bi-pencil-square text-warning' : 'bi-person-plus-fill text-success' ?> me-2"></i>
            <?= $edit ? 'Edit Data Pemilih' : 'Tambah Pemilih Baru' ?>
          </span>
        </div>
        <div class="card-body p-4">
          <form method="POST">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            
            <div class="mb-3">
              <label class="form-label">Nama Lengkap (Siswa / Guru / Staf)</label>
              <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Kelas / Jabatan</label>
              <input type="text" name="kelas" id="inputKelas" class="form-control" placeholder="Contoh: X / XI / XII / Guru / Staf" value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>" required>
            </div>

            <div class="mb-4">
              <label class="form-label">Password / Token Login</label>
              <div class="input-group">
                <input type="text" name="password" id="inputToken" class="form-control" placeholder="Contoh: X-4821" value="<?= htmlspecialchars($edit['password'] ?? '') ?>" required>
                <button type="button" class="btn btn-outline-success fw-semibold px-3" style="border-top-right-radius: 12px; border-bottom-right-radius: 12px;" onclick="generateToken()" title="Buat Token Acak">
                  <i class="bi bi-shuffle"></i> Acak
                </button>
              </div>
              <small class="text-muted d-block mt-1">Klik <strong>Acak</strong> untuk membuat kode token otomatis.</small>
            </div>
            
            <button type="submit" class="btn btn-save w-100">
              <i class="bi bi-check2-circle me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Simpan Data Pemilih' ?>
            </button>

            <?php if ($edit): ?>
              <a href="siswa.php" class="btn btn-light w-100 mt-2 border rounded-3 fw-semibold">
                <i class="bi bi-x-circle me-1"></i> Batal Edit
              </a>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>

    <!-- TABEL DAFTAR PEMILIH -->
    <div class="col-lg-8">
      <div class="card card-custom">
        <div class="card-header-custom">
          <div class="d-flex align-items-center gap-2">
            <span><i class="bi bi-mortarboard-fill text-success me-1"></i> Daftar Pemilih</span>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
              <?= $totalSiswa ?> Orang
            </span>
          </div>

          <div class="d-flex align-items-center gap-2 flex-wrap">
            <input type="text" id="searchSiswa" class="form-control search-input" placeholder="Cari nama, kelas, token..." onkeyup="filterSiswa()" style="width: 210px;">
            <a href="import_siswa.php" class="btn btn-import">
              <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Import Excel
            </a>
          </div>
        </div>

        <div class="card-body p-0 table-responsive">
          <table class="table table-hover align-middle mb-0" id="tabelSiswa">
            <thead>
              <tr>
                <th class="ps-4">Nama Pemilih</th>
                <th>Kelas</th>
                <th>Token Login</th>
                <th>Status Voting</th>
                <th class="text-center pe-4">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($totalSiswa > 0): ?>
                <?php while ($s = $list->fetch_assoc()): ?>
                <tr>
                  <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($s['nama']) ?></td>
                  <td><span class="badge bg-light text-secondary border"><?= htmlspecialchars($s['kelas']) ?></span></td>
                  <td><span class="token-badge"><?= htmlspecialchars($s['password'] ?? '-') ?></span></td>
                  <td>
                    <?php if ($s['sudah_voting']): ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i>Sudah
                      </span>
                    <?php else: ?>
                      <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                        <i class="bi bi-clock me-1"></i>Belum
                      </span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center pe-4" style="white-space: nowrap;">
                    <a href="?edit=<?= $s['id'] ?>" class="btn btn-warning btn-action me-1" title="Edit Pemilih">
                      <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a href="?hapus=<?= $s['id'] ?>" class="btn btn-danger btn-action" title="Hapus Pemilih" onclick="return confirm('Hapus data <?= htmlspecialchars(addslashes($s['nama'])) ?>? Riwayat suaranya juga akan ikut terhapus.')">
                      <i class="bi bi-trash-fill"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-5 text-muted">
                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                    Belum ada data siswa/pemilih yang terdaftar.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function generateToken() {
    const kelasVal = document.getElementById('inputKelas').value.trim().toUpperCase();
    let prefix = 'OS';
    if (kelasVal.startsWith('GURU')) prefix = 'GR';
    else if (kelasVal.startsWith('STAF')) prefix = 'ST';
    else if (kelasVal !== '') prefix = kelasVal.replace(/[^A-Z0-9]/g, '').substring(0, 3);

    const angka = Math.floor(1000 + Math.random() * 9000);
    document.getElementById('inputToken').value = prefix + '-' + angka;
  }

  function filterSiswa() {
    const keyword = document.getElementById('searchSiswa').value.toLowerCase();
    const rows = document.querySelectorAll('#tabelSiswa tbody tr');
    rows.forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
  }
</script>
</body>
</html>