<?php
session_start();
require 'config.php';

// Cek apakah siswa sudah login
if (!isset($_SESSION['status_login'])) {
    header("location: index.php");
    exit;
}

$siswa_id = $_SESSION['id_siswa'];

// Ambil pilihan ketua dan wakil dari form voting.php
$calon_ketua_id = intval($_POST['calon_ketua_id'] ?? 0);
$calon_wakil_id = intval($_POST['calon_wakil_id'] ?? 0);

// Validasi jika belum memilih lengkap
if (!$calon_ketua_id || !$calon_wakil_id) {
    echo "<script>alert('Anda harus memilih Ketua dan Wakil Ketua!'); window.location='voting.php';</script>";
    exit;
}

// Cek apakah siswa sudah pernah voting sebelumnya (mencegah double vote)
$cek_status = $conn->query("SELECT sudah_voting FROM siswa WHERE id = $siswa_id")->fetch_assoc();
if ($cek_status['sudah_voting'] == 1) {
    session_destroy();
    die("Kamu sudah memilih sebelumnya! <a href='index.php'>Kembali</a>");
}

// 1. Masukkan pilihan Ketua ke tabel votes (kolom calon_id)
$conn->query("INSERT INTO votes (siswa_id, calon_id) VALUES ($siswa_id, $calon_ketua_id)");

// 2. Masukkan pilihan Wakil ke tabel votes (kolom calon_id)
$conn->query("INSERT INTO votes (siswa_id, calon_id) VALUES ($siswa_id, $calon_wakil_id)");

// 3. Update status siswa di tabel siswa menjadi sudah voting (sudah_voting = 1)
$conn->query("UPDATE siswa SET sudah_voting = 1 WHERE id = $siswa_id");

// Hancurkan session login
session_destroy();

// Redirect ke halaman awal dengan pesan sukses
header("location: sukses.php");
exit;
?>