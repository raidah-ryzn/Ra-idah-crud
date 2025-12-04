<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID produk tidak valid!");
}

// Ambil data produk
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    die("Produk tidak ditemukan!");
}

if ($_POST) {
    $nama = trim($_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    if ($nama && $harga > 0 && $stok >= 0) {
        $stmt = $koneksi->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
        $stmt->execute([$nama, $harga, $stok, $id]);
        header("Location: produk.php?pesan=edit");
        exit;
    } else {
        $error = "Data tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Edit Produk</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" value="<?= $produk['harga'] ?>" min="1" required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $produk['stok'] ?>" min="0" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="produk_index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>