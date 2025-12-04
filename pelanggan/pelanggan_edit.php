<?php
include(__DIR__ . '/../koneksi.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID pelanggan tidak valid!");
}

$stmt = $koneksi->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ?");
$stmt->execute([$id]);
$pelanggan = $stmt->fetch();

if (!$pelanggan) {
    die("Pelanggan tidak ditemukan!");
}

if ($_POST) {
    $nama = trim($_POST['nama_pelanggan']);
    $no_hp = trim($_POST['no_hp']);

    if ($nama && $no_hp && preg_match('/^08[0-9]{9,13}$/', $no_hp)) {
        $stmt = $koneksi->prepare("UPDATE pelanggan SET nama_pelanggan = ?, no_hp = ? WHERE id_pelanggan = ?");
        $stmt->execute([$nama, $no_hp, $id]);
        header("Location: pelanggan_index.php?pesan=edit");
        exit;
    } else {
        $error = "Data tidak valid! Pastikan format HP benar.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Edit Pelanggan</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($pelanggan['nama_pelanggan']) ?>" required>
        </div>
        <div class="mb-3">
            <label>No. HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($pelanggan['no_hp']) ?>" required>
            <div class="form-text">Contoh: 081234567890</div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="pelanggan/pelanggan_index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>