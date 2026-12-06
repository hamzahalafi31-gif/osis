<?php 
require 'auth.php'; 

if (isset($_GET['hapus_vote'])) {
    $siswa_id = intval($_GET['hapus_vote']);
    $conn->query("DELETE FROM votes WHERE siswa_id=$siswa_id");
    $conn->query("UPDATE siswa SET sudah_voting=0 WHERE id=$siswa_id");
    header('Location: dashboard.php?reset=ok');
    exit;
}

// Ambil statistik ringkas pemilih
$stat = $conn->query("
    SELECT 
        COUNT(*) AS total_pemilih,
        SUM(CASE WHEN sudah_voting = 1 THEN 1 ELSE 0 END) AS sudah_memilih
    FROM siswa
")->fetch_assoc();

$total_pemilih = (int)($stat['total_pemilih'] ?? 0);
$sudah_memilih = (int)($stat['sudah_memilih'] ?? 0);
$belum_memilih = max(0, $total_pemilih - $sudah_memilih);
$persen_partisipasi = $total_pemilih > 0 ? round(($sudah_memilih / $total_pemilih) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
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

  /* KARTU STATISTIK RINGKAS */
  .stat-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 20px 22px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    height: 100%;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s ease;
  }

  .stat-card:hover {
    transform: translateY(-3px);
  }

  .stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
  }

  .stat-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  .stat-value {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
  }

  /* KARTU KONTEN UTAMA */
  .card-custom { 
    border: 1px solid #e2e8f0; 
    border-radius: 20px; 
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); 
    margin-bottom: 28px; 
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

  /* PROGRESS BAR PEROLEHAN SUARA */
  .rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 26px;
    padding: 0 8px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 800;
    margin-right: 8px;
  }

  .rank-1 { background: #fef08a; color: #854d0e; border: 1px solid #fde047; }
  .rank-other { background: #f1f5f9; color: #475569; }

  .progress-custom {
    height: 22px; 
    border-radius: 50px; 
    background-color: #e2e8f0;
    overflow: hidden;
  }

  .bar-winner { 
    background: linear-gradient(90deg, var(--primary-green), var(--emerald), var(--accent-lime)); 
    border-radius: 50px;
    transition: width 0.6s ease; 
  }

  .bar-normal { 
    background: linear-gradient(90deg, #0f766e, #10b981); 
    border-radius: 50px;
    transition: width 0.6s ease; 
  }

  /* TABEL PEMILIH */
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

  .btn-reset {
    white-space: nowrap;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 6px 12px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  .search-input, .filter-select {
    border-radius: 10px;
    border: 1.5px solid #cbd5e1;
    font-size: 0.88rem;
    padding: 7px 14px;
  }

  .search-input:focus, .filter-select:focus {
    border-color: var(--emerald);
    box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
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
          <a class="nav-link active" href="dashboard.php"><i class="bi bi-bar-chart-fill me-1"></i> Hasil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="calon.php"><i class="bi bi-people-fill me-1"></i> Calon</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="siswa.php"><i class="bi bi-mortarboard-fill me-1"></i> Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="export_excel.php"><i class="bi bi-file-earmark-excel-fill me-1"></i> Export</a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="nav-link text-danger fw-bold" href="logout.php" style="background: rgba(239, 68, 68, 0.18); color: #fecaca !important;" onclick="return confirm('Keluar dari panel admin?')">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">

  <?php if (isset($_GET['reset'])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> Suara pemilih berhasil direset. Pemilih dapat melakukan voting kembali.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- KARTU STATISTIK PARTISIPASI -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon" style="background: #ecfdf5; color: #065f46;">
          <i class="bi bi-people-fill"></i>
        </div>
        <div>
          <div class="stat-label">Total Pemilih</div>
          <div class="stat-value"><?= $total_pemilih ?></div>
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon" style="background: #dcfce7; color: #15803d;">
          <i class="bi bi-check-circle-fill"></i>
        </div>
        <div>
          <div class="stat-label">Sudah Memilih</div>
          <div class="stat-value text-success"><?= $sudah_memilih ?></div>
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon" style="background: #fef9c3; color: #a16207;">
          <i class="bi bi-hourglass-split"></i>
        </div>
        <div>
          <div class="stat-label">Belum Memilih</div>
          <div class="stat-value text-warning"><?= $belum_memilih ?></div>
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon" style="background: #f0fdf4; color: #059669;">
          <i class="bi bi-pie-chart-fill"></i>
        </div>
        <div>
          <div class="stat-label">Partisipasi</div>
          <div class="stat-value"><?= $persen_partisipasi ?>%</div>
        </div>
      </div>
    </div>
  </div>

  <!-- GRAFIK PEROLEHAN SUARA -->
  <div class="row">
    <!-- HASIL KETUA -->
    <div class="col-lg-6">
      <div class="card card-custom">
        <div class="card-header-custom">
          <span><i class="bi bi-award-fill text-success me-2"></i>Hasil Calon Ketua OSIS</span>
          <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">Real-Time</span>
        </div>
        <div class="card-body p-4">
          <?php
          $total_ketua = $conn->query("SELECT COUNT(*) t FROM votes v JOIN calon c ON v.calon_id=c.id WHERE c.jabatan='ketua'")->fetch_assoc()['t'];
          $q = $conn->query("SELECT c.nama, COUNT(v.id) jml FROM calon c LEFT JOIN votes v ON v.calon_id=c.id WHERE c.jabatan='ketua' GROUP BY c.id ORDER BY jml DESC");
          $no = 1;
          while ($r = $q->fetch_assoc()):
            $persen = $total_ketua ? round($r['jml'] / $total_ketua * 100, 1) : 0;
            $rankClass = ($no === 1 && $r['jml'] > 0) ? 'rank-1' : 'rank-other';
            $barClass = ($no === 1 && $r['jml'] > 0) ? 'bar-winner' : 'bar-normal';
          ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark">
                  <span class="rank-badge <?= $rankClass ?>">#<?= $no ?></span>
                  <?= htmlspecialchars($r['nama']) ?>
                </span>
                <span class="fw-bold small text-success"><?= $r['jml'] ?> suara (<?= $persen ?>%)</span>
              </div>
              <div class="progress progress-custom">
                <div class="progress-bar <?= $barClass ?>" style="width: <?= $persen ?>%"></div>
              </div>
            </div>
          <?php 
            $no++;
          endwhile; 
          ?>
          <div class="pt-3 mt-3 border-top d-flex justify-content-between text-muted small">
            <span>Total suara sah Ketua:</span>
            <strong class="text-dark fs-6"><?= $total_ketua ?> Suara</strong>
          </div>
        </div>
      </div>
    </div>

    <!-- HASIL WAKIL -->
    <div class="col-lg-6">
      <div class="card card-custom">
        <div class="card-header-custom">
          <span><i class="bi bi-people-fill text-success me-2"></i>Hasil Calon Wakil Ketua</span>
          <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">Real-Time</span>
        </div>
        <div class="card-body p-4">
          <?php
          $total_wakil = $conn->query("SELECT COUNT(*) t FROM votes v JOIN calon c ON v.calon_id=c.id WHERE c.jabatan='wakil'")->fetch_assoc()['t'];
          $q = $conn->query("SELECT c.nama, COUNT(v.id) jml FROM calon c LEFT JOIN votes v ON v.calon_id=c.id WHERE c.jabatan='wakil' GROUP BY c.id ORDER BY jml DESC");
          $no = 1;
          while ($r = $q->fetch_assoc()):
            $persen = $total_wakil ? round($r['jml'] / $total_wakil * 100, 1) : 0;
            $rankClass = ($no === 1 && $r['jml'] > 0) ? 'rank-1' : 'rank-other';
            $barClass = ($no === 1 && $r['jml'] > 0) ? 'bar-winner' : 'bar-normal';
          ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark">
                  <span class="rank-badge <?= $rankClass ?>">#<?= $no ?></span>
                  <?= htmlspecialchars($r['nama']) ?>
                </span>
                <span class="fw-bold small text-success"><?= $r['jml'] ?> suara (<?= $persen ?>%)</span>
              </div>
              <div class="progress progress-custom">
                <div class="progress-bar <?= $barClass ?>" style="width: <?= $persen ?>%"></div>
              </div>
            </div>
          <?php 
            $no++;
          endwhile; 
          ?>
          <div class="pt-3 mt-3 border-top d-flex justify-content-between text-muted small">
            <span>Total suara sah Wakil:</span>
            <strong class="text-dark fs-6"><?= $total_wakil ?> Suara</strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TABEL DAFTAR PEMILIH -->
  <div class="card card-custom">
    <div class="card-header-custom">
      <span><i class="bi bi-card-checklist text-success me-2"></i>Daftar Pemilih & Riwayat Suara</span>
      
      <!-- PENCARIAN & FILTER -->
      <div class="d-flex gap-2 flex-wrap">
        <input type="text" id="searchPemilih" class="form-control search-input" placeholder="Cari nama / kelas..." onkeyup="filterTabel()" style="width: 210px;">
        <select id="filterStatus" class="form-select filter-select" onchange="filterTabel()" style="width: 155px;">
          <option value="all">Semua Status</option>
          <option value="Sudah">Sudah Memilih</option>
          <option value="Belum">Belum Memilih</option>
        </select>
      </div>
    </div>

    <div class="card-body p-0 table-responsive">
      <table class="table table-hover align-middle mb-0" id="tabelPemilih">
        <thead>
          <tr>
            <th class="ps-4">No</th>
            <th>Nama Pemilih</th>
            <th>Kelas / Jabatan</th>
            <th>Status</th>
            <th>Pilihan Ketua</th>
            <th>Pilihan Wakil</th>
            <th>Waktu</th>
            <th class="text-center pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $q = $conn->query("
            SELECT s.id as s_id, s.nama, s.kelas, s.sudah_voting, 
                   GROUP_CONCAT(CASE WHEN c.jabatan='ketua' THEN c.nama END) as pilihan_ketua,
                   GROUP_CONCAT(CASE WHEN c.jabatan='wakil' THEN c.nama END) as pilihan_wakil,
                   MAX(v.waktu) as waktu
            FROM siswa s LEFT JOIN votes v ON v.siswa_id=s.id LEFT JOIN calon c ON c.id=v.calon_id
            GROUP BY s.id ORDER BY waktu DESC, s.nama
          ");
          $i = 1;
          while ($r = $q->fetch_assoc()):
            $isSudah = ($r['sudah_voting'] == 1);
            $statusBadge = $isSudah 
              ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i>Sudah</span>' 
              : '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1"><i class="bi bi-clock me-1"></i>Belum</span>';
            $statusText = $isSudah ? 'Sudah' : 'Belum';
            $pilihan_ketua = $r['pilihan_ketua'] ?? '-';
            $pilihan_wakil = $r['pilihan_wakil'] ?? '-';
            $waktu = $r['waktu'] ?? '-';
          ?>
            <tr data-status="<?= $statusText ?>">
              <td class="ps-4 text-muted fw-semibold"><?= $i++ ?></td>
              <td><strong class="text-dark"><?= htmlspecialchars($r['nama']) ?></strong></td>
              <td><span class="badge bg-light text-secondary border"><?= htmlspecialchars($r['kelas']) ?></span></td>
              <td><?= $statusBadge ?></td>
              <td class="fw-medium"><?= htmlspecialchars($pilihan_ketua) ?></td>
              <td class="fw-medium"><?= htmlspecialchars($pilihan_wakil) ?></td>
              <td><small class="text-muted"><?= htmlspecialchars($waktu) ?></small></td>
              <td class="text-center pe-4">
                <?php if ($isSudah): ?>
                  <a href="?hapus_vote=<?= $r['s_id'] ?>" class="btn btn-outline-danger btn-reset" onclick="return confirm('Reset suara milik <?= htmlspecialchars(addslashes($r['nama'])) ?>? Pemilih akan bisa memilih ulang.')">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                  </a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function filterTabel() {
    const keyword = document.getElementById('searchPemilih').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;
    const rows = document.querySelectorAll('#tabelPemilih tbody tr');

    rows.forEach(row => {
      const text = row.innerText.toLowerCase();
      const status = row.getAttribute('data-status');
      const matchKeyword = text.includes(keyword);
      const matchStatus = (statusFilter === 'all' || status === statusFilter);
      row.style.display = (matchKeyword && matchStatus) ? '' : 'none';
    });
  }
</script>
</body>
</html>