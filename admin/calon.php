<?php
require 'auth.php';

// Hapus Calon
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $f = $conn->query("SELECT foto FROM calon WHERE id=$id")->fetch_assoc();
    if ($f && !empty($f['foto']) && file_exists("../uploads/" . $f['foto'])) {
        unlink("../uploads/" . $f['foto']);
    }
    $conn->query("DELETE FROM calon WHERE id=$id");
    header('Location: calon.php?msg=deleted');
    exit;
}

// Tambah / Edit Calon
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $jabatan = $conn->real_escape_string($_POST['jabatan']);
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $visi = $conn->real_escape_string(trim($_POST['visi_misi']));
    $foto = $_POST['foto_lama'] ?? '';

    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $fotoBaru = uniqid('calon_') . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/$fotoBaru")) {
                // Hapus foto lama jika sedang edit dan diganti foto baru
                if ($id && !empty($foto) && file_exists("../uploads/$foto")) {
                    unlink("../uploads/$foto");
                }
                $foto = $fotoBaru;
            }
        }
    }

    if ($id) {
        $conn->query("UPDATE calon SET jabatan='$jabatan', nama='$nama', visi_misi='$visi', foto='$foto' WHERE id=$id");
        header('Location: calon.php?msg=updated');
    } else {
        $conn->query("INSERT INTO calon (jabatan, nama, visi_misi, foto) VALUES ('$jabatan','$nama','$visi','$foto')");
        header('Location: calon.php?msg=added');
    }
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM calon WHERE id=" . intval($_GET['edit']))->fetch_assoc();
}
$list = $conn->query("SELECT * FROM calon ORDER BY jabatan ASC, id ASC");
$totalCalon = $list ? $list->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Calon | E-Voting OSIS SMK Al-Ma'mun Sumedang</title>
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
  }

  .form-label {
    font-size: 0.86rem;
    font-weight: 700;
    color: #334155;
  }

  .form-control, .form-select { 
    border-radius: 12px; 
    padding: 11px 14px; 
    background: #f8fafc; 
    border: 1.5px solid #cbd5e1;
    font-size: 0.92rem;
  }

  .form-control:focus, .form-select:focus {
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

  /* FOTO / AVATAR TABEL & PREVIEW FORM */
  .preview-thumb { 
    width: 62px; 
    height: 76px; 
    object-fit: cover; 
    object-position: center 15%;
    border-radius: 12px; 
    border: 2px solid #e2e8f0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08); 
  }

  .avatar-thumb {
    width: 62px;
    height: 76px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ecfdf5 0%, #dcfce7 100%);
    border: 2px solid #a7f3d0;
    color: var(--primary-green);
    font-weight: 800;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .form-preview-box {
    width: 110px;
    height: 138px;
    border-radius: 14px;
    border: 2px dashed #cbd5e1;
    background: #f8fafc;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
  }

  .form-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 15%;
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
  }

  .table td {
    padding: 14px 16px;
    font-size: 0.9rem;
    border-bottom: 1px solid #f1f5f9;
  }

  .badge-ketua {
    background: #fef9c3;
    color: #854d0e;
    border: 1px solid #fde047;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 0.76rem;
  }

  .badge-wakil {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 0.76rem;
  }

  .btn-action {
    border-radius: 10px;
    padding: 6px 11px;
    font-weight: 600;
    font-size: 0.82rem;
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
          <a class="nav-link active" href="calon.php"><i class="bi bi-people-fill me-1"></i> Calon</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="siswa.php"><i class="bi bi-mortarboard-fill me-1"></i> Siswa</a>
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
        'added' => 'Data calon baru berhasil ditambahkan.',
        'updated' => 'Perubahan data calon berhasil disimpan.',
        'deleted' => 'Data calon berhasil dihapus.'
      ][$_GET['msg']] ?? 'Perubahan berhasil disimpan.';
    ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> <?= $pesan ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- FORM INPUT / EDIT CALON -->
    <div class="col-lg-4">
      <div class="card card-custom">
        <div class="card-header-custom">
          <span>
            <i class="bi <?= $edit ? 'bi-pencil-square text-warning' : 'bi-person-plus-fill text-success' ?> me-2"></i>
            <?= $edit ? 'Edit Data Calon' : 'Tambah Calon Baru' ?>
          </span>
        </div>
        <div class="card-body p-4">
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($edit['foto'] ?? '') ?>">
            
            <div class="mb-3">
              <label class="form-label">Jabatan Pencalonan</label>
              <select name="jabatan" class="form-select" required>
                <option value="ketua" <?= (isset($edit['jabatan']) && $edit['jabatan'] == 'ketua') ? 'selected' : '' ?>>Calon Ketua OSIS</option>
                <option value="wakil" <?= (isset($edit['jabatan']) && $edit['jabatan'] == 'wakil') ? 'selected' : '' ?>>Calon Wakil Ketua OSIS</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Nama Lengkap Calon</label>
              <input type="text" name="nama" class="form-control" placeholder="Contoh: Muhammad Naufal Kholil" value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Visi & Misi</label>
              <textarea name="visi_misi" class="form-control" rows="4" placeholder="Tuliskan visi dan misi singkat calon..."><?= htmlspecialchars($edit['visi_misi'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-4">
              <label class="form-label">Pas Foto (JPG / PNG / WEBP)</label>
              <input type="file" name="foto" id="inputFoto" class="form-control" accept="image/*" onchange="previewGambar(event)">
              <small class="text-muted d-block mt-1">Gunakan rasio potret (3:4) agar pas di bingkai bilik suara.</small>

              <?php 
                $adaFotoEdit = !empty($edit['foto']) && file_exists("../uploads/" . $edit['foto']);
              ?>
              <div class="form-preview-box" id="boxPreview" style="<?= $adaFotoEdit ? '' : 'display:none;' ?>">
                <img id="imgPreview" src="<?= $adaFotoEdit ? '../uploads/' . htmlspecialchars($edit['foto']) : '' ?>" alt="Preview">
              </div>
            </div>
            
            <button type="submit" class="btn btn-save w-100">
              <i class="bi bi-check2-circle me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Simpan Data Calon' ?>
            </button>

            <?php if ($edit): ?>
              <a href="calon.php" class="btn btn-light w-100 mt-2 border rounded-3 fw-semibold">
                <i class="bi bi-x-circle me-1"></i> Batal Edit
              </a>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>

    <!-- TABEL DAFTAR CALON -->
    <div class="col-lg-8">
      <div class="card card-custom">
        <div class="card-header-custom">
          <span><i class="bi bi-people-fill text-success me-2"></i>Daftar Kandidat Terdaftar</span>
          <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
            Total: <?= $totalCalon ?> Calon
          </span>
        </div>

        <div class="card-body p-0 table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-4" style="width: 90px;">Foto</th>
                <th>Nama & Jabatan</th>
                <th>Visi & Misi</th>
                <th class="text-center pe-4" style="width: 120px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($totalCalon > 0): ?>
                <?php while ($c = $list->fetch_assoc()): 
                  $fotoPath = '../uploads/' . ($c['foto'] ?? '');
                  $hasFoto = !empty($c['foto']) && file_exists($fotoPath);
                  $inisial = strtoupper(substr(trim($c['nama']), 0, 2));
                  $isKetua = ($c['jabatan'] === 'ketua');
                ?>
                <tr>
                  <td class="ps-4">
                    <?php if ($hasFoto): ?>
                      <img class="preview-thumb" src="<?= htmlspecialchars($fotoPath) ?>" alt="<?= htmlspecialchars($c['nama']) ?>">
                    <?php else: ?>
                      <div class="avatar-thumb"><?= htmlspecialchars($inisial) ?></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($c['nama']) ?></div>
                    <?php if ($isKetua): ?>
                      <span class="badge-ketua"><i class="bi bi-award-fill me-1"></i>Calon Ketua</span>
                    <?php else: ?>
                      <span class="badge-wakil"><i class="bi bi-person-badge-fill me-1"></i>Calon Wakil</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <small class="text-muted d-block" style="max-width: 280px; line-height: 1.5;">
                      <?php 
                        $vm = trim($c['visi_misi'] ?? '');
                        echo $vm ? htmlspecialchars(mb_strimwidth($vm, 0, 90, '...')) : '<em>Belum diisi</em>';
                      ?>
                    </small>
                  </td>
                  <td class="text-center pe-4" style="white-space: nowrap;">
                    <a href="?edit=<?= $c['id'] ?>" class="btn btn-warning btn-action me-1" title="Edit Calon">
                      <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a href="?hapus=<?= $c['id'] ?>" class="btn btn-danger btn-action" title="Hapus Calon" onclick="return confirm('Hapus kandidat <?= htmlspecialchars(addslashes($c['nama'])) ?>?')">
                      <i class="bi bi-trash-fill"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" class="text-center py-5 text-muted">
                    <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                    Belum ada data calon yang ditambahkan.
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
  function previewGambar(event) {
    const file = event.target.files[0];
    const box = document.getElementById('boxPreview');
    const img = document.getElementById('imgPreview');
    if (file) {
      img.src = URL.createObjectURL(file);
      box.style.display = 'flex';
    }
  }
</script>
</body>
</html>