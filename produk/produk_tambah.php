<?php
include(__DIR__ . '/../koneksi.php');

if ($_POST) {
    $nama = trim($_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    if ($nama && $harga > 0 && $stok >= 0) {
        $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $harga, $stok]);
        header("Location: produk.php?pesan=tambah");
        exit;
    } else {
        $error = "Semua field harus diisi dengan data valid!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Tambah Produk Baru</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required placeholder="Contoh: Sabun Mandi">
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" min="1" required placeholder="Contoh: 5000">
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" min="0" required placeholder="Contoh: 100">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="produk_index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>