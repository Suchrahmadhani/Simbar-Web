<?php
// koneksi.php - Skrip koneksi database SIMBAR
$db_host = 'localhost';
$db_user = 'simbar_uts';
$db_pass = '12345678';
$db_name = 'db_simbar';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
