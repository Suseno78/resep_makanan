<?php
// File: config/koneksi.php

$servername = "localhost"; // Nama server, biasanya "localhost"
$username = "root"; // Username database Anda
$password = ""; // Password database Anda
$dbname = "database_schema"; // Nama database yang ingin Anda hubungkan

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jika koneksi berhasil, Anda bisa menambahkan pesan atau log di sini
// echo "Koneksi berhasil";
?>
