<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if (!$id) die("ID tidak valid!");

// Ambil data penjualan lama
$stmt = $koneksi->prepare("
    SELECT * FROM penjualan 
    WHERE id_penjualan = ?
");
$stmt->execute([$id]);
$penjualan_lama = $stmt->fetch();
if (!$penjualan_lama) die("Data tidak ditemukan!");

// Ambil produk & pelanggan
$produk = $koneksi->query("SELECT * FROM produk")->fetchAll();
$pelanggan = $koneksi->query("SELECT * FROM pelanggan")->fetchAll();

if ($_POST) {
    $id_produk_baru = $_POST['id_produk'];
    $id_pelanggan_baru = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah_baru = (int)$_POST['jumlah'];

    // Ambil harga produk baru
    $stmt = $koneksi->prepare("SELECT harga, stok FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk_baru]);
    $produk_baru = $stmt->fetch();
    if (!$produk_baru) die("Produk tidak ditemukan!");

    // Kembalikan stok lama
    $stmt = $koneksi->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk = ?");
    $stmt->execute([$penjualan_lama['jumlah'], $penjualan_lama['id_produk']]);

    if ($jumlah_baru > $produk_baru['stok']) {
        $error = "Stok tidak mencukupi untuk jumlah baru!";
        // Kembalikan stok yang sempat dikembalikan
        $stmt = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
        $stmt->execute([$penjualan_lama['jumlah'], $penjualan_lama['id_produk']]);
    } else {
        // Kurangi stok baru
        $stmt = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
        $stmt->execute([$jumlah_baru, $id_produk_baru]);

        // Update penjualan
        $total_harga = $produk_baru['harga'] * $jumlah_baru;
        $stmt = $koneksi->prepare("
            UPDATE penjualan 
            SET id_produk = ?, id_pelanggan = ?, tanggal = ?, jumlah = ?, total_harga = ?
            WHERE id_penjualan = ?
        ");
        $stmt->execute([$id_produk_baru, $id_pelanggan_baru, $tanggal, $jumlah_baru, $total_harga, $id]);

        header("Location: penjualan.php?pesan=berhasil_edit");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penjualan</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Edit Penjualan</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-control" required>
                <?php foreach ($produk as $p): ?>
                    <option value="<?= $p['id_produk'] ?>" <?= $p['id_produk'] == $penjualan_lama['id_produk'] ? 'selected' : '' ?>>
                        <?= $p['nama_produk'] ?> (Stok: <?= $p['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control" required>
                <?php foreach ($pelanggan as $pl): ?>
                    <option value="<?= $pl['id_pelanggan'] ?>" <?= $pl['id_pelanggan'] == $penjualan_lama['id_pelanggan'] ? 'selected' : '' ?>>
                        <?= $pl['nama_pelanggan'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $penjualan_lama['tanggal'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $penjualan_lama['jumlah'] ?>" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
