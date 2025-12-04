<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $koneksi->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
    $stmt->execute([$id]);
}

header("Location: pelanggan_index.php?pesan=hapus");
exit;
?>