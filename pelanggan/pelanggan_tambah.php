<?php
include(__DIR__ . '/../koneksi.php');

if ($_POST) {
    $nama = trim($_POST['nama_pelanggan']);
    $no_hp = trim($_POST['no_hp']);

    // Validasi sederhana
    if ($nama && $no_hp && preg_match('/^08[0-9]{9,13}$/', $no_hp)) {
        $stmt = $koneksi->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES (?, ?)");
        $stmt->execute([$nama, $no_hp]);
        header("Location: pelanggan_index.php?pesan=tambah");
        exit;
    } else {
        $error = "Nama dan nomor HP wajib diisi. Format HP: 08xxxxxxxxxx (10–14 digit).";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Tambah Pelanggan Baru</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" required placeholder="Contoh: Andi Wijaya">
        </div>
        <div class="mb-3">
            <label>No. HP</label>
            <input type="text" name="no_hp" class="form-control" required placeholder="Contoh: 081234567890">
            <div class="form-text">Harus diawali 08 dan terdiri dari 10–14 digit angka.</div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="pelanggan/pelanggan_index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>