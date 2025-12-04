<?php
include(__DIR__ . '/../koneksi.php');

$stmt = $koneksi->query("SELECT * FROM produk ORDER BY nama_produk");
$produk_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Data Produk</h2>
    <a href="produk_tambah.php" class="btn btn-success mb-3">+ Tambah Produk</a>
    
    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success">Berhasil <?= $_GET['pesan'] ?> data produk!</div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk_list as $p): ?>
            <tr>
                <td><?= $p['id_produk'] ?></td>
                <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                <td><?= $p['stok'] ?> unit</td>
                <td>
                    <a href="produk_edit.php?id=<?= $p['id_produk'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="produk_hapus.php?id=<?= $p['id_produk'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>