<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->execute([$id]);
}

header("Location: produk.php?pesan=hapus");
exit;
?>