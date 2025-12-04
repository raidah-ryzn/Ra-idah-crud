<?php
include(__DIR__ . '/../koneksi.php');

// Ambil daftar produk & pelanggan
$produk = $koneksi->query("SELECT * FROM produk")->fetchAll();
$pelanggan = $koneksi->query("SELECT * FROM pelanggan")->fetchAll();

if ($_POST) {
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = (int)$_POST['jumlah'];

    // Ambil harga produk
    $stmt = $koneksi->prepare("SELECT harga, stok FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    $produk_data = $stmt->fetch();

    if (!$produk_data) {
        die("Produk tidak ditemukan!");
    }

    if ($jumlah > $produk_data['stok']) {
        $error = "Stok tidak mencukupi!";
    } else {
        $total_harga = $produk_data['harga'] * $jumlah;
        $stmt = $koneksi->prepare("INSERT INTO penjualan (id_produk, id_pelanggan, tanggal, jumlah, total_harga) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_produk, $id_pelanggan, $tanggal, $jumlah, $total_harga]);

        // Kurangi stok
        $stmt = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
        $stmt->execute([$jumlah, $id_produk]);

        header("Location: penjualan.php?pesan=berhasil_tambah");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Tambah Penjualan Baru</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($produk as $p): ?>
                    <option value="<?= $p['id_produk'] ?>"><?= $p['nama_produk'] ?> (Stok: <?= $p['stok'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach ($pelanggan as $pl): ?>
                    <option value="<?= $pl['id_pelanggan'] ?>"><?= $pl['nama_pelanggan'] ?> (<?= $pl['no_hp'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>