<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'function.php';

$type = isset($_GET['type']) ? $_GET['type'] : null;
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$type || !$id) {
    header("Location: index.php");
    exit;
}

// logika untuk mengambil data 
if ($type === 'buku') {
    $title = "Ubah Data Buku";
    $data_lama = query("SELECT * FROM buku WHERE id_buku = $id")[0];
    $kategori = query("SELECT * FROM kategori ORDER BY nama_kategori ASC"); 
    $redirect_success = "index.php?page=buku"; 
} elseif ($type === 'kategori') {
    $title = "Ubah Data Kategori";
    $data_lama = query("SELECT * FROM kategori WHERE id_kategori = $id")[0];
    $redirect_success = "index.php?page=kategori"; 
} else {
    header("Location: index.php");
    exit;
}

// logika Submit Form
if (isset($_POST["submit"])) {
    $success = false;
    
    if ($type === 'buku') {
        if (ubahBuku($_POST) > 0) $success = true;
    } elseif ($type === 'kategori') {
        if (ubahKategori($_POST) > 0) $success = true;
    }

    if ($success) {
        echo "<script>alert('Data $type berhasil diubah!'); window.location.href = '$redirect_success';</script>";
    } else {
        echo "<script>alert('Data $type gagal diubah atau tidak ada perubahan!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?> - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bs-pink-accent: #E91E63; }
        .text-pink-dark { color: var(--bs-pink-accent) !important; }
        .btn-pink-custom { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: white; }
        .btn-pink-custom:hover { background-color: #C2185B; border-color: #C2185B; color: white; }
    </style>
</head>
<body class="bg-light">
    
    <main class="container mt-5">
        <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px;">
            <h2 class="text-center mb-4 text-pink-dark"><?= $title; ?></h2>
            
            <form action="" method="post">
                
                <?php if ($type === 'kategori'): ?>
                    <input type="hidden" name="id_kategori" value="<?= htmlspecialchars($data_lama['id_kategori']); ?>">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required value="<?= htmlspecialchars($data_lama['nama_kategori']); ?>">
                    </div>

                <?php elseif ($type === 'buku'): ?>
                    <input type="hidden" name="id_buku" value="<?= htmlspecialchars($data_lama['id_buku']); ?>">
                    <div class="mb-3">
                        <label for="judul_buku" class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" id="judul_buku" name="judul_buku" required value="<?= htmlspecialchars($data_lama['judul_buku']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis" value="<?= htmlspecialchars($data_lama['penulis']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" min="1900" max="<?= date('Y') ?>" required value="<?= htmlspecialchars($data_lama['tahun_terbit']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $kat) : ?>
                                <option value="<?= $kat['id_kategori']; ?>" 
                                    <?= ($kat['id_kategori'] == $data['id_kategori'] ? 'selected' : ''); ?>>
                                    <?= htmlspecialchars($kat['kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" required min="0" value="<?= htmlspecialchars($data_lama['stok']); ?>">
                    </div>
                <?php endif; ?>
                
                <button type="submit" name="submit" class="btn btn-pink-custom w-100 mt-3">Ubah Data</button>
                <a href="<?= ($type === 'buku' ? 'index.php?page=buku' : 'index.php?page=kategori'); ?>" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>