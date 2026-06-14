<?php
// setup_admin.php - Jalankan SEKALI untuk membuat / reset akun admin.
// Akses via: http://localhost/simbar/setup_admin.php  lalu HAPUS file ini.
require 'koneksi.php';

$username = 'admin';
$password_plain = 'admin123';
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE password = VALUES(password)");
mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat / direset.<br>";
    echo "Username: <b>$username</b><br>";
    echo "Password: <b>$password_plain</b><br><br>";
    echo "<b>Hapus file ini setelah selesai!</b>";
} else {
    echo 'Gagal: ' . mysqli_error($conn);
}
