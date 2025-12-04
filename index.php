<?php
// Cek apakah user sudah login
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            background: linear-gradient(135deg, #198754, #157347);
            color: white;
            font-weight: 600;
        }
        .stat-card {
            height: 100%;
        }
        .footer {
            margin-top: 3rem;
            padding: 1rem 0;
            background: #343a40;
            color: white;
            text-align: center;
        }
        .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> Toko Sejahtera</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="pelanggan/pelanggan_index.php"><i class="bi bi-people"></i> Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="produk/produk.php"><i class="bi bi-box"></i> Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php"><i class="bi bi-graph-up"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="penjualan/penjualan.php"><i class="bi bi-cart-check"></i> Penjualan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="penjualan/tambah_penjualan.php"><i class="bi bi-cart-plus"></i> Tambah Penjualan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <!-- Header -->
    <h1 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Admin</h1>
    <p class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>! Berikut ringkasan aktivitas toko.</p>

    <!-- Statistik Ringkas -->
    <div class="row g-4 mb-4">
        <?php
        include(__DIR__ . '/koneksi.php');

        // Hitung jumlah pelanggan
        $stmt = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan");
        $total_pelanggan = $stmt->fetchColumn();

        // Hitung jumlah produk
        $stmt = $koneksi->query("SELECT COUNT(*) as total FROM produk");
        $total_produk = $stmt->fetchColumn();

        // Hitung jumlah penjualan
        $stmt = $koneksi->query("SELECT COUNT(*) as total FROM penjualan");
        $total_penjualan = $stmt->fetchColumn();

        // Hitung total pendapatan
        $stmt = $koneksi->query("SELECT SUM(total_harga) as total FROM penjualan");
        $total_pendapatan = $stmt->fetchColumn() ?: 0;
        ?>
        
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h5 class="card-title text-success"><i class="bi bi-people fs-1"></i></h5>
                    <h2 class="card-text"><?= $total_pelanggan ?></h2>
                    <p class="card-text text-muted">Total Pelanggan</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary"><i class="bi bi-box fs-1"></i></h5>
                    <h2 class="card-text"><?= $total_produk ?></h2>
                    <p class="card-text text-muted">Total Produk</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning"><i class="bi bi-cart-check fs-1"></i></h5>
                    <h2 class="card-text"><?= $total_penjualan ?></h2>
                    <p class="card-text text-muted">Total Penjualan</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title text-danger"><i class="bi bi-cash-stack fs-1"></i></h5>
                    <h2 class="card-text">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h2>
                    <p class="card-text text-muted">Total Pendapatan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-journal-text"></i> Aktivitas Terbaru</span>
                    <a href="penjualan/penjualan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php
                        $stmt = $koneksi->prepare("
                            SELECT p.id_penjualan, pr.nama_produk, pl.nama_pelanggan, p.tanggal, p.total_harga
                            FROM penjualan p
                            JOIN produk pr ON p.id_produk = pr.id_produk
                            JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                            ORDER BY p.tanggal DESC LIMIT 5
                        ");
                        $stmt->execute();
                        $recent_sales = $stmt->fetchAll();

                        if (empty($recent_sales)) {
                            echo '<li class="list-group-item text-muted">Belum ada transaksi.</li>';
                        } else {
                            foreach ($recent_sales as $sale):
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($sale['nama_pelanggan']) ?></strong> beli <em><?= htmlspecialchars($sale['nama_produk']) ?></em>
                                <br>
                                <small class="text-muted">
                                    <?= date('d M Y H:i', strtotime($sale['tanggal'])) ?>
                                </small>
                            </div>
                            <span class="badge bg-success">Rp <?= number_format($sale['total_harga'], 0, ',', '.') ?></span>
                        </li>
                        <?php endforeach; } ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-tools"></i> Aksi Cepat</span>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="penjualan/tambah_penjualan.php" class="btn btn-success"><i class="bi bi-cart-plus"></i> Tambah Penjualan</a>
                        <a href="pelanggan/pelanggan_tambah.php" class="btn btn-info"><i class="bi bi-person-plus"></i> Tambah Pelanggan</a>
                        <a href="produk/produk_tambah.php" class="btn btn-warning text-dark"><i class="bi bi-box-seam"></i> Tambah Produk</a>
                        <a href="logout.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Footer -->
<footer class="footer mt-5">
    <div class="container">
        <p class="mb-0">© <?= date('Y') ?> Toko Sejahtera • Sistem Manajemen Penjualan</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>