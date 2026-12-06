<?php
// Mengaktifkan sesi secara aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$pass = ''; // Kosongkan jika menggunakan pengaturan bawaan XAMPP/Laragon
$db   = 'osis'; // Pastikan nama database ini sama dengan yang Anda buat di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
?>