<?php
require 'auth.php';
require 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$error = '';

// Load data
$stmt = mysqli_prepare($conn, "SELECT * FROM barang WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { header('Location: dashboard.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode     = trim($_POST['kode_barang'] ?? '');
    $nama     = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $stok     = (int)($_POST['stok'] ?? 0);
    $harga    = (float)($_POST['harga'] ?? 0);

    if ($kode === '' || $nama === '' || $kategori === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE barang SET kode_barang=?, nama_barang=?, kategori=?, stok=?, harga=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'sssidi', $kode, $nama, $kategori, $stok, $harga, $id);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: dashboard.php?msg=' . urlencode('Barang berhasil diperbarui.'));
            exit;
        } else {
            $error = 'Gagal memperbarui: ' . mysqli_error($conn);
        }
    }
    // Refresh tampilan form dengan input terbaru
    $data = array_merge($data, [
        'kode_barang' => $kode, 'nama_barang' => $nama,
        'kategori' => $kategori, 'stok' => $stok, 'harga' => $harga,
    ]);
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Barang - SIMBAR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width: 600px; margin-top: 5vh;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3">Edit Barang</h4>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" maxlength="10"
                           value="<?= htmlspecialchars($data['kode_barang']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <?php $kategoriList = ['Elektronik','Pakaian','Makanan','Lainnya']; ?>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriList as $k): ?>
                            <option value="<?= $k ?>" <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                        <?php endforeach; ?>
                        <?php if (!in_array($data['kategori'], $kategoriList, true) && $data['kategori'] !== ''): ?>
                            <option value="<?= htmlspecialchars($data['kategori']) ?>" selected>
                                <?= htmlspecialchars($data['kategori']) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0"
                               value="<?= (int)$data['stok'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" step="0.01" name="harga" class="form-control" min="0"
                               value="<?= htmlspecialchars($data['harga']) ?>" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
