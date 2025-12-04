<?php
include(__DIR__ . '/../koneksi.php');

// Ambil semua penjualan dengan JOIN
$stmt = $koneksi->prepare("
    SELECT p.id_penjualan, pr.nama_produk, pl.nama_pelanggan, p.tanggal, p.jumlah, p.total_harga
    FROM penjualan p
    JOIN produk pr ON p.id_produk = pr.id_produk
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    ORDER BY p.tanggal DESC
");
$stmt->execute();
$penjualan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan - Toko Sejahtera</title>
    <!-- Bootstrap 5 CSS (diperbaiki: spasi dihapus) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (opsional, untuk ikon) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .header {
            background: linear-gradient(135deg, #198754, #157347);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .header h1 {
            font-weight: 600;
            margin: 0;
            font-size: 2rem;
        }
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .btn-sm {
            margin: 0 2px;
        }
    </style>
</head>
<body>

<div class="header text-center">
    <h1><i class="bi bi-cart-check-fill"></i> Data Penjualan</h1>
    <p class="mb-0">Toko Sejahtera • Semua transaksi tercatat dengan rapi</p>
</div>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="tambah_penjualan.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Penjualan</a>
    </div>

    <?php if (empty($penjualan)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-inbox"></i> Belum ada data penjualan.
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($penjualan as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_penjualan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td>
                            <?php
                            // Format tanggal ke Indonesia: 02 Desember 2025
                            $date = new DateTime($row['tanggal']);
                            echo $date->format('d F Y');
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <a href="edit_penjualan.php?id=<?= urlencode($row['id_penjualan']) ?>" 
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus_penjualan.php?id=<?= urlencode($row['id_penjualan']) ?>" 
                               class="btn btn-sm btn-danger" 
                               title="Hapus"
                               onclick="return confirm('Yakin ingin menghapus penjualan ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <footer class="mt-5 text-center text-muted">
        <small>© <?= date('Y') ?> Toko Sejahtera. Semua hak dilindungi.</small>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>