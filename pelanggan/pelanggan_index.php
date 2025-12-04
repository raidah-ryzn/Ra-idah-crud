<?php
include(__DIR__ . '/../koneksi.php');

$stmt = $koneksi->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan");
$pelanggan_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pelanggan</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Data Pelanggan</h2>
    <a href="pelanggan_tambah.php" class="btn btn-success mb-3">+ Tambah Pelanggan</a>
    
    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success">Berhasil <?= $_GET['pesan'] ?> data pelanggan!</div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pelanggan_list as $p): ?>
            <tr>
                <td><?= $p['id_pelanggan'] ?></td>
                <td><?= htmlspecialchars($p['nama_pelanggan']) ?></td>
                <td><?= htmlspecialchars($p['no_hp']) ?></td>
                <td>
                    <a href="pelanggan_edit.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="pelanggan_hapus.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus pelanggan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>