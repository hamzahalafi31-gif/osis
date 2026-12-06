<?php
require 'config.php';

// Cek apakah siswa sudah login atau belum
if (!isset($_SESSION['status_login'])) {
    header("location: index.php");
    exit;
}

$siswa_id = intval($_SESSION['id_siswa'] ?? 0);
$s = $conn->query("SELECT * FROM siswa WHERE id=$siswa_id")->fetch_assoc();

if (!$s) {
    die('Data pemilih tidak ditemukan. <a href="index.php">Kembali ke halaman login</a>');
}
if ($s['sudah_voting'] || ($s['status_vote'] ?? 'belum') === 'sudah') {
    die('Anda sudah menggunakan hak suara! <a href="index.php">Kembali</a>');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bilik Suara | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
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
    background-color: #f1f5f9; 
    padding-bottom: 120px; /* Ruang untuk bilah ringkasan bawah */
    color: #0f172a;
  }

  /* HEADER BILIK SUARA */
  .header-bilik { 
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 60%, #0f766e 100%); 
    color: #ffffff; 
    padding: 28px 20px 36px; 
    border-bottom-left-radius: 32px; 
    border-bottom-right-radius: 32px; 
    box-shadow: 0 12px 28px rgba(2, 44, 34, 0.22); 
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
  }

  .header-bilik::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; width: 100%; height: 5px;
    background: linear-gradient(90deg, var(--primary-green), var(--accent-lime), var(--accent-gold));
  }

  .header-logo {
    width: 54px;
    height: 54px;
    background: #ffffff;
    border-radius: 50%;
    padding: 4px;
    object-fit: contain;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }

  .voter-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(8px);
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.88rem;
  }

  /* QUOTE MOTIVASI */
  .quote-box {
    background: #ffffff;
    border-left: 5px solid var(--accent-gold);
    padding: 16px 22px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    margin: 0 auto 36px auto;
    max-width: 820px;
    color: #334155;
    font-size: 0.92rem;
  }

  /* JUDUL SEKSI */
  .section-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 12px;
    margin-bottom: 24px;
  }

  .section-title h4 {
    font-weight: 800;
    color: var(--dark-green);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .section-badge {
    background: #ecfdf5;
    color: var(--primary-green);
    border: 1px solid #a7f3d0;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 50px;
  }

  /* KARTU CALON */
  .card-calon { 
    border: 2px solid #e2e8f0; 
    border-radius: 20px; 
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1); 
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04); 
    cursor: pointer; 
    background: #ffffff;
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(18px);
    animation: staggerFadeIn 0.55s ease-out forwards;
  }

  .card-calon:hover { 
    transform: translateY(-6px); 
    border-color: #6ee7b7;
    box-shadow: 0 16px 30px rgba(6, 95, 70, 0.12); 
  }

  .card-calon.selected { 
    border: 2.5px solid var(--emerald); 
    background: #f0fdf4; 
    box-shadow: 0 14px 28px rgba(5, 150, 105, 0.18);
  }

  /* Badge Nomor Urut */
  .nomor-urut {
    position: absolute;
    top: 14px; left: 14px;
    background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
    color: #ffffff;
    min-width: 40px; height: 40px;
    padding: 0 10px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 12px;
    font-weight: 800;
    font-size: 1rem;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    border: 1.5px solid rgba(255,255,255,0.3);
  }

  /* Centang Terpilih di Pojok Kanan */
  .check-badge {
    position: absolute;
    top: 14px; right: 14px;
    background: var(--emerald);
    color: #ffffff;
    width: 34px; height: 34px;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(5, 150, 105, 0.4);
  }

  .card-calon.selected .check-badge {
    display: flex;
    animation: popIn 0.25s ease-out;
  }

 /* Area Foto / Avatar (Tampil Penuh dari Kepala hingga Dada) */
  .foto-wrapper {
    width: 100%;
    aspect-ratio: 3 / 4; /* Rasio pas foto vertikal penuh tanpa dibatasi max-height */
    background: linear-gradient(135deg, #ecfdf5 0%, #e2e8f0 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
  }

  .card-img-top { 
    width: 100%;
    height: 100%; 
    object-fit: cover; 
    object-position: center 12%; /* Pas untuk pas foto (rambut aman) sekaligus foto berjarak */
  }

  .avatar-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #64748b;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #ecfdf5 0%, #e2e8f0 100%);
  }

  .avatar-circle {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: #ffffff;
    color: var(--primary-green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 800;
    box-shadow: 0 6px 16px rgba(6, 95, 70, 0.12);
    margin-bottom: 8px;
  }

  /* Ringkasan Visi Misi */
  .visi-preview {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    font-size: 0.86rem;
    color: #475569;
    line-height: 1.5;
  }

  .btn-detail-visi {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--primary-green);
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    border-radius: 8px;
    padding: 5px 12px;
    transition: 0.2s;
  }

  .btn-detail-visi:hover {
    background: #d1fae5;
    color: var(--dark-green);
  }

  .btn-pilih { 
    background: #f1f5f9; 
    color: #334155; 
    border-radius: 12px; 
    font-weight: 700; 
    font-size: 0.92rem;
    width: 100%; 
    padding: 12px; 
    border: 1.5px solid #e2e8f0; 
    transition: all 0.2s ease;
  }

  .card-calon:hover .btn-pilih {
    background: #ecfdf5;
    border-color: #6ee7b7;
    color: var(--primary-green);
  }

  .card-calon.selected .btn-pilih { 
    background: linear-gradient(135deg, var(--primary-green), var(--emerald)); 
    border-color: transparent;
    color: #ffffff; 
    box-shadow: 0 6px 14px rgba(5, 150, 105, 0.28);
  }

  /* STICKY SUMMARY BAR DI BAWAH */
  .sticky-vote-bar {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(12px);
    border-top: 1px solid #e2e8f0;
    box-shadow: 0 -10px 25px rgba(15, 23, 42, 0.08);
    padding: 14px 20px;
    z-index: 1030;
  }

  .btn-submit-vote { 
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%); 
    color: #ffffff; 
    font-size: 0.95rem; 
    font-weight: 700; 
    border-radius: 12px; 
    padding: 12px 28px; 
    border: none; 
    box-shadow: 0 6px 18px rgba(6, 95, 70, 0.3); 
    transition: all 0.25s ease; 
  }

  .btn-submit-vote:hover:not(:disabled) { 
    transform: translateY(-2px); 
    box-shadow: 0 10px 22px rgba(6, 95, 70, 0.4);
  }

  .btn-submit-vote:disabled {
    background: #cbd5e1;
    color: #64748b;
    box-shadow: none;
    cursor: not-allowed;
  }

  @keyframes staggerFadeIn { to { opacity: 1; transform: translateY(0); } }
  @keyframes popIn { 0% { transform: scale(0.5); } 100% { transform: scale(1); } }
</style>
</head>
<body>

<!-- HEADER -->
<div class="header-bilik">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
      <div class="d-flex align-items-center gap-3 text-center text-md-start">
        <img src="assets/logo-sekolah.jpg" alt="Logo SMK Al-Ma'mun" class="header-logo" onerror="this.style.display='none'">
        <div>
          <span class="text-uppercase fw-bold small" style="color: #bef264; letter-spacing: 0.8px;">SMK Al-Ma'mun Sumedang</span>
          <h3 class="fw-bold mb-0">Bilik Suara E-Voting OSIS</h3>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center">
        <div class="voter-pill">
          <i class="bi bi-person-check-fill text-warning"></i>
          <span>Pemilih: <strong><?= htmlspecialchars($s['nama']) ?></strong> (<?= htmlspecialchars($s['kelas']) ?>)</span>
        </div>
        <a href="index.php" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="return confirm('Keluar dari bilik suara?')">
          <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
      </div>
    </div>
  </div>
</div>

<div class="container">
  
  <!-- QUOTE MOTIVASI -->
  <div class="quote-box d-flex align-items-center gap-3">
    <i class="bi bi-megaphone-fill fs-3 text-warning flex-shrink-0"></i>
    <div>
      <strong class="text-dark d-block mb-1">Panduan Pencoblosan:</strong>
      <span>Pilih <strong>1 Calon Ketua OSIS</strong> dan <strong>1 Calon Wakil Ketua OSIS</strong> sesuai hati nurani Anda. Pilihan bersifat rahasia dan tidak dapat diubah setelah dikirim.</span>
    </div>
  </div>

  <form action="proses_vote.php" method="POST" id="formVoting" onsubmit="return validasiForm()">
    <input type="hidden" name="siswa_id" value="<?= $s['id'] ?>">
    <input type="hidden" name="calon_ketua_id" id="input_ketua" required>
    <input type="hidden" name="calon_wakil_id" id="input_wakil" required>

    <!-- SEKSI 1: CALON KETUA OSIS -->
    <div class="mb-5">
      <div class="section-title">
        <h4><i class="bi bi-award-fill text-success"></i> Calon Ketua OSIS</h4>
        <span class="section-badge" id="badge-status-ketua">Wajib Pilih 1</span>
      </div>

      <div class="row g-4">
        <?php
        $ketua = $conn->query("SELECT * FROM calon WHERE jabatan='ketua' ORDER BY id");
        $no_ketua = 1;
        while ($c = $ketua->fetch_assoc()):
          $fotoPath = 'uploads/' . ($c['foto'] ?? '');
          $hasFoto = !empty($c['foto']) && file_exists($fotoPath);
          $inisial = strtoupper(substr(trim($c['nama']), 0, 2));
        ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card card-calon h-100" id="card-ketua-<?= $c['id'] ?>" onclick="pilih('ketua', <?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['nama'])) ?>')" style="animation-delay: <?= $no_ketua * 0.1 ?>s;">
            <div class="nomor-urut">0<?= $no_ketua++ ?></div>
            <div class="check-badge"><i class="bi bi-check-lg"></i></div>
            
            <div class="foto-wrapper">
              <?php if ($hasFoto): ?>
                <img src="<?= htmlspecialchars($fotoPath) ?>" class="card-img-top" alt="<?= htmlspecialchars($c['nama']) ?>">
              <?php else: ?>
                <div class="avatar-placeholder">
                  <div class="avatar-circle"><?= htmlspecialchars($inisial) ?></div>
                  <small class="fw-semibold text-muted">Calon Ketua OSIS</small>
                </div>
              <?php endif; ?>
            </div>

            <div class="card-body d-flex flex-column p-4">
              <h5 class="fw-bold text-dark text-center mb-2"><?= htmlspecialchars($c['nama']) ?></h5>
              <p class="visi-preview text-center flex-grow-1 mb-3">
                <?= nl2br(htmlspecialchars($c['visi_misi'] ?: 'Belum ada keterangan visi & misi.')) ?>
              </p>

              <div class="text-center mb-3">
                <button type="button" class="btn-detail-visi" onclick="event.stopPropagation(); bukaModalVisi('Calon Ketua OSIS', '<?= htmlspecialchars(addslashes($c['nama'])) ?>', `<?= htmlspecialchars(addslashes($c['visi_misi'])) ?>`)">
                  <i class="bi bi-file-text me-1"></i> Lihat Visi & Misi
                </button>
              </div>

              <button type="button" class="btn-pilih mt-auto" id="btn-ketua-<?= $c['id'] ?>">
                <i class="bi bi-hand-index-thumb me-1"></i> Pilih Ketua
              </button>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- SEKSI 2: CALON WAKIL KETUA OSIS -->
    <div class="mb-4">
      <div class="section-title">
        <h4><i class="bi bi-people-fill text-success"></i> Calon Wakil Ketua OSIS</h4>
        <span class="section-badge" id="badge-status-wakil">Wajib Pilih 1</span>
      </div>

      <div class="row g-4">
        <?php
        $wakil = $conn->query("SELECT * FROM calon WHERE jabatan='wakil' ORDER BY id");
        $no_wakil = 1;
        while ($c = $wakil->fetch_assoc()):
          $fotoPath = 'uploads/' . ($c['foto'] ?? '');
          $hasFoto = !empty($c['foto']) && file_exists($fotoPath);
          $inisial = strtoupper(substr(trim($c['nama']), 0, 2));
        ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card card-calon h-100" id="card-wakil-<?= $c['id'] ?>" onclick="pilih('wakil', <?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['nama'])) ?>')" style="animation-delay: <?= $no_wakil * 0.1 ?>s;">
            <div class="nomor-urut">0<?= $no_wakil++ ?></div>
            <div class="check-badge"><i class="bi bi-check-lg"></i></div>
            
            <div class="foto-wrapper">
              <?php if ($hasFoto): ?>
                <img src="<?= htmlspecialchars($fotoPath) ?>" class="card-img-top" alt="<?= htmlspecialchars($c['nama']) ?>">
              <?php else: ?>
                <div class="avatar-placeholder">
                  <div class="avatar-circle"><?= htmlspecialchars($inisial) ?></div>
                  <small class="fw-semibold text-muted">Calon Wakil Ketua</small>
                </div>
              <?php endif; ?>
            </div>

            <div class="card-body d-flex flex-column p-4">
              <h5 class="fw-bold text-dark text-center mb-2"><?= htmlspecialchars($c['nama']) ?></h5>
              <p class="visi-preview text-center flex-grow-1 mb-3">
                <?= nl2br(htmlspecialchars($c['visi_misi'] ?: 'Belum ada keterangan visi & misi.')) ?>
              </p>

              <div class="text-center mb-3">
                <button type="button" class="btn-detail-visi" onclick="event.stopPropagation(); bukaModalVisi('Calon Wakil Ketua OSIS', '<?= htmlspecialchars(addslashes($c['nama'])) ?>', `<?= htmlspecialchars(addslashes($c['visi_misi'])) ?>`)">
                  <i class="bi bi-file-text me-1"></i> Lihat Visi & Misi
                </button>
              </div>

              <button type="button" class="btn-pilih mt-auto" id="btn-wakil-<?= $c['id'] ?>">
                <i class="bi bi-hand-index-thumb me-1"></i> Pilih Wakil
              </button>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- STICKY SUMMARY BAR -->
    <div class="sticky-vote-bar">
      <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-3 small">
          <div>
            <span class="text-muted">Ketua:</span>
            <strong id="summary-ketua" class="text-danger">Belum dipilih</strong>
          </div>
          <span class="text-muted d-none d-md-inline">|</span>
          <div>
            <span class="text-muted">Wakil:</span>
            <strong id="summary-wakil" class="text-danger">Belum dipilih</strong>
          </div>
        </div>

        <button type="submit" id="btnSubmitVote" class="btn-submit-vote w-100 w-md-auto" disabled>
          <i class="bi bi-check2-circle me-1"></i> KIRIM SUARA SAYA
        </button>
      </div>
    </div>

  </form>
</div>

<!-- MODAL DETAIL VISI & MISI -->
<div class="modal fade" id="modalVisiMisi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header text-white" style="background: linear-gradient(135deg, #022c22, #065f46); border-top-left-radius: 20px; border-top-right-radius: 20px;">
        <div>
          <span class="badge bg-warning text-dark mb-1" id="modalJabatan">Jabatan</span>
          <h5 class="modal-title fw-bold" id="modalNamaCalon">Nama Calon</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <h6 class="fw-bold text-success mb-2"><i class="bi bi-card-checklist me-1"></i> Visi & Misi</h6>
        <div id="modalIsiVisi" class="text-secondary" style="white-space: pre-line; line-height: 1.6;"></div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let pilihanKetua = null, pilihanWakil = null;
  let namaKetua = "", namaWakil = "";

  function pilih(jabatan, id, nama) {
    if (jabatan === 'ketua') {
      if (pilihanKetua) {
        document.getElementById('card-ketua-' + pilihanKetua).classList.remove('selected');
        document.getElementById('btn-ketua-' + pilihanKetua).innerHTML = '<i class="bi bi-hand-index-thumb me-1"></i> Pilih Ketua';
      }
      pilihanKetua = id;
      namaKetua = nama;
      document.getElementById('input_ketua').value = id;
      document.getElementById('card-ketua-' + id).classList.add('selected');
      document.getElementById('btn-ketua-' + id).innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Ketua Terpilih';

      const sumKetua = document.getElementById('summary-ketua');
      sumKetua.textContent = nama;
      sumKetua.className = 'text-success';

      const badgeKetua = document.getElementById('badge-status-ketua');
      badgeKetua.textContent = 'Sudah Dipilih';
      badgeKetua.style.background = '#dcfce7';
    } else {
      if (pilihanWakil) {
        document.getElementById('card-wakil-' + pilihanWakil).classList.remove('selected');
        document.getElementById('btn-wakil-' + pilihanWakil).innerHTML = '<i class="bi bi-hand-index-thumb me-1"></i> Pilih Wakil';
      }
      pilihanWakil = id;
      namaWakil = nama;
      document.getElementById('input_wakil').value = id;
      document.getElementById('card-wakil-' + id).classList.add('selected');
      document.getElementById('btn-wakil-' + id).innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Wakil Terpilih';

      const sumWakil = document.getElementById('summary-wakil');
      sumWakil.textContent = nama;
      sumWakil.className = 'text-success';

      const badgeWakil = document.getElementById('badge-status-wakil');
      badgeWakil.textContent = 'Sudah Dipilih';
      badgeWakil.style.background = '#dcfce7';
    }

    // Aktifkan tombol kirim jika Ketua dan Wakil sudah dipilih
    document.getElementById('btnSubmitVote').disabled = !(pilihanKetua && pilihanWakil);
  }

  function bukaModalVisi(jabatan, nama, visi) {
    document.getElementById('modalJabatan').textContent = jabatan;
    document.getElementById('modalNamaCalon').textContent = nama;
    document.getElementById('modalIsiVisi').textContent = visi || 'Belum ada keterangan visi & misi.';
    const modal = new bootstrap.Modal(document.getElementById('modalVisiMisi'));
    modal.show();
  }

  function validasiForm() {
    if (!pilihanKetua || !pilihanWakil) {
      alert("Anda harus memilih 1 Calon Ketua OSIS dan 1 Calon Wakil Ketua OSIS!");
      return false;
    }
    return confirm("Konfirmasi Pilihan Anda:\n\n• Ketua OSIS: " + namaKetua + "\n• Wakil Ketua OSIS: " + namaWakil + "\n\nApakah Anda yakin? Suara yang sudah dikirim tidak dapat diubah.");
  }
</script>
</body>
</html>