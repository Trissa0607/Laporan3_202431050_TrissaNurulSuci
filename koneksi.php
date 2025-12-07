<?php
// Pengaturan Koneksi Database menggunakan mysqli extension
$host = "localhost";    // Host database
$user = "root";         // Username MySQL 
$db   = "db_mahasiswa"; // Nama database yang dibuat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (mysqli_connect_errno()) {
    // Jika koneksi gagal, hentikan program dan tampilkan pesan error
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>