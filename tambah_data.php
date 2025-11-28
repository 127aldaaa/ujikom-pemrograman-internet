<?php
session_start();
require 'function.php'; 

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : null;

if ($type === 'buku') {
    $title = "Tambah Data Buku";
    $redirect_success = "index.php?page=buku"; 
    $kategori = query("SELECT * FROM kategori ORDER BY nama_kategori ASC"); 
} elseif ($type === 'kategori') {
    $title = "Tambah Data Kategori";
    $redirect_success = "index.php?page=kategori"; 
} else {
    header("Location: index.php");
    exit;
}

if (isset($_POST["submit"])) {
    $success = false;
    
    if ($type === 'buku') {
        // --- LOGIKA UPLOAD GAMBAR ---
        // 1. panggil fungsi upload 
        $sampul = upload(); 
        
        // Cek jika upload GAGAL dan BUKAN karena TIDAK ADA FILE (error 4)
        if ($sampul === false) {
            // Jika upload gagal karena validasi (tipe/ukuran) atau error sistem
            echo "<script>alert('Gagal mengunggah sampul!');</script>";
            // Langsung keluar tanpa memproses tambahBuku
            $success = false;
        } else {
            // 2. tambahkan nama file sampul (atau string kosong jika tidak ada upload) ke array POST
            $_POST['sampul'] = $sampul; 

            // 3. panggil fungsi tambahBuku
            if (tambahBuku($_POST) > 0) $success = true;
        }

    } elseif ($type === 'kategori') {
        if (tambahKategori($_POST) > 0) $success = true;
    }

    if ($success) {
        echo "<script>alert('Data $type berhasil ditambahkan!'); window.location.href = '$redirect_success';</script>";
    } else {
        // hanya tampilkan pesan gagal umum jika proses database gagal
        // pesan gagal upload sudah ditampilkan di atas
        if ($sampul !== false) {
             echo "<script>alert('Data $type gagal ditambahkan atau sudah ada!');</script>";
        }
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
        :root { --bs-pink-accent: #ff69b4; }
        .text-pink-dark { color: var(--bs-pink-accent) !important; }
        .btn-pink-custom { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: white; }
        .btn-pink-custom:hover { background-color: #ff85c1; border-color: #ff85c1; color: white; }
    </style>
</head>
<body class="bg-light">
    
    <main class="container mt-5">
        <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px;">
            <h2 class="text-center mb-4 text-pink-dark"><?= $title; ?></h2>
            
            <form action="" method="post" enctype="multipart/form-data">
                
                <?php if ($type === 'kategori'): ?>
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
                    </div>

                <?php elseif ($type === 'buku'): ?>
                    <div class="mb-3">
                        <label for="judul_buku" class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" id="judul_buku" name="judul_buku" required>
                    </div>
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis">
                    </div>
                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" min="1900" max="<?= date('Y') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="sampul" class="form-label">Sampul</label>
                        <input type="file" class="form-control" id="sampul" name="sampul" accept="image/*">
                        <div class="form-text">Maksimal ukuran file: 2MB. Format yang didukung: JPG, JPEG, PNG.</div>
                    </div>
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $ktgr) : ?>
                                <option value="<?= $ktgr['id_kategori']; ?>"><?= htmlspecialchars($ktgr['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                   

                <?php endif; ?>
                
                <button type="submit" name="submit" class="btn btn-pink-custom w-100 mt-3">Simpan Data</button>
                <a href="<?= ($type === 'buku' ? 'index.php?page=buku' : 'index.php?page=kategori'); ?>" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>