<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if ($id) {
    // Ambil data penjualan untuk kembalikan stok
    $stmt = $koneksi->prepare("SELECT id_produk, jumlah FROM penjualan WHERE id_penjualan = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if ($data) {
        // Kembalikan stok
        $stmt = $koneksi->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk = ?");
        $stmt->execute([$data['jumlah'], $data['id_produk']]);

        // Hapus penjualan
        $stmt = $koneksi->prepare("DELETE FROM penjualan WHERE id_penjualan = ?");
        $stmt->execute([$id]);
    }
}

header("Location: penjualan.php?pesan=berhasil_hapus");
exit;
?>