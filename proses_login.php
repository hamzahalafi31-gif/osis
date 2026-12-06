<?php
session_start();
require 'config.php'; // Menghubungkan ke database ($conn)

if (isset($_POST['login'])) {
    // Ambil data dari form dan bersihkan input
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $password = $conn->real_escape_string(trim($_POST['password']));

    // Query untuk mencocokkan nama dan password (LOWER digunakan agar tidak sensitif huruf besar/kecil)
    $query = $conn->query("SELECT * FROM siswa WHERE LOWER(nama) = LOWER('$nama') AND password = '$password'");
    
    if ($query->num_rows > 0) {
        $data = $query->fetch_assoc();
        
        // Cek apakah siswa sudah melakukan voting (sesuaikan dengan nama kolom di database Anda)
        // Contoh jika menggunakan kolom 'sudah_voting' (0 = belum, 1 = sudah) atau 'status_vote' ('belum'/'sudah')
        if (isset($data['status_vote']) && $data['status_vote'] == 'sudah') {
            echo "<script>alert('Mohon maaf, Anda sudah menggunakan hak pilih sebelumnya!'); window.location='index.php';</script>";
        } elseif (isset($data['sudah_voting']) && $data['sudah_voting'] == 1) {
            echo "<script>alert('Mohon maaf, Anda sudah menggunakan hak pilih sebelumnya!'); window.location='index.php';</script>";
        } else {
            // Set session login berhasil
            $_SESSION['id_siswa'] = $data['id']; // ID siswa
            $_SESSION['nama_siswa'] = $data['nama'];
            $_SESSION['status_login'] = true;

            // Alihkan langsung ke halaman voting
            header("location: voting.php");
            exit;
        }
    } else {
        echo "<script>alert('Nama atau Password salah! Periksa kembali data Anda.'); window.location='index.php';</script>";
    }
} else {
    header("location: index.php");
    exit;
}
?>