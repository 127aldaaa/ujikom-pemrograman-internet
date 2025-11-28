<?php
session_start();
require 'function.php'; 

// cek apakah pengguna sudah login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'buku'; 
$username_login = $_SESSION["username"]; 

// --- PENGATURAN PAGINASI GLOBAL ---
$data_per_halaman = 2; 
$halaman_aktif = (isset($_GET["halaman"])) ? (int)$_GET["halaman"] : 1;
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : ''; 

// logika data
if ($page === 'buku') {
    // 1. hitung total data buku tanpa limit
    $query_count = "SELECT COUNT(*) AS total FROM buku";
    $total_data = query($query_count)[0]['total'];
    $jumlah_halaman = ceil($total_data / $data_per_halaman);
    $awal_data = ($data_per_halaman * $halaman_aktif) - $data_per_halaman;

    // 2. query utama dengan paginasi dan pengurutan 
    // FIXED: Menghapus kolom 'stok' dari SELECT jika tidak digunakan
    $query_buku = "SELECT b.*, k.nama_kategori FROM buku b 
                   LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                   ORDER BY b.tanggal_input DESC
                   LIMIT $awal_data, $data_per_halaman";
    
    $data = query($query_buku);

} elseif ($page === 'kategori') {
    global $koneksi; 
    
    // 1. logika pencarian kategori 
    $keyword = mysqli_real_escape_string($koneksi, $keyword);
    $query_kategori_base = "SELECT * FROM kategori";

    if (!empty($keyword)) {
        // filter WHERE untuk mencari nama_kategori
        $query_kategori_base .= " WHERE nama_kategori LIKE '%$keyword%'";
    }

    // 2. hitung total data kategori 
    $total_data = count(query($query_kategori_base)); 
    $jumlah_halaman = ceil($total_data / $data_per_halaman);
    $awal_data = ($data_per_halaman * $halaman_aktif) - $data_per_halaman;

    // 3. query utama kategori dengan paginasi dan pngurutan
    $query_kategori_final = $query_kategori_base . " ORDER BY tanggal_input DESC LIMIT $awal_data, $data_per_halaman";
    $data = query($query_kategori_final);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIMBS - <?= ucfirst($page); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { 
            --bs-pink-dark: hotpink;
            --bs-pink-accent: hotpink; 
        }
        .navbar-pink-custom { 
            background-color: var(--bs-pink-dark); 
        }
        .navbar-pink-custom .navbar-brand,
        .navbar-pink-custom .nav-link { 
            color: white !important; 
        }
        .text-pink-dark { color: var(--bs-pink-accent) !important; }
        .btn-pink-custom { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: white; }
        .btn-pink-custom:hover { background-color: #ff85c1; border-color: #ff85c1; color: white; }
        .page-link { color: var(--bs-pink-accent); }
        .page-item.active .page-link { background-color: var(--bs-pink-accent); border-color: var(--bs-pink-accent); color: white; }
        .dropdown-menu a { color: black !important; } 
        .table img {
            max-width: 50px;
            height: auto;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(245, 6, 193, 0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-pink-custom shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistem Informasi Manajemen Buku Sederhana</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link me-3">Hallo! <?php echo htmlspecialchars($username_login); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-outline-light ms-2" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
        
        <div class="container mt-3">
            <div class="btn-group mb-2">
                <button class="btn btn-pink-custom dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Data : <?= ucfirst($page); ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item <?= $page == 'buku' ? 'active bg-pink-custom' : '' ?>" href="index.php?page=buku">Buku</a></li>
                    <li><a class="dropdown-item <?= $page == 'kategori' ? 'active bg-pink-custom' : '' ?>" href="index.php?page=kategori">Kategori Buku</a></li>
                </ul>
            </div>
            <main class="mt-2">
                <h1 class="text-pink-dark mb-3">Daftar <?= ucfirst($page); ?></h1>
                <div class="d-flex justify-content-between mb-3">
                    <a href="tambah_data.php?type=<?= $page; ?>" class="btn btn-pink-custom">
                        Tambah Data <?= ucfirst($page); ?>
                    </a>

                    <?php if ($page === 'kategori'): ?>
                    <form action="index.php" method="get" class="d-flex" style="width: 350px;">
                        <input type="hidden" name="page" value="kategori">
                        <input type="text" name="keyword" class="form-control me-2" placeholder="Cari data kategori..." 
                                value="<?= htmlspecialchars($keyword); ?>">
                        <button type="submit" class="btn btn-pink-custom">Cari</button>
                        <?php if (!empty($keyword)): ?>
                            <a href="index.php?page=kategori" class="btn btn-secondary ms-2">Reset</a>
                        <?php endif; ?>
                    </form>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="text-white" style="background-color: var(--bs-pink-dark);">
                            <?php if ($page === 'buku'): ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Sampul</th>
                                    <th>Judul Buku</th>
                                    <th>Penulis</th>
                                    <th>Tahun Terbit</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            <?php elseif ($page === 'kategori'): ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kategori</th>
                                    <th>Tanggal Input</th>
                                    <th>Aksi</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php 
                            $no_urut = $awal_data + 1; // mulai nomor urut dari awal data per halaman
                            
                            $colspan = $page === 'buku' ? '7' : '4';

                            if (empty($data)): ?>
                                <tr><td colspan="<?= $colspan; ?>" class="text-center">Belum ada data <?= $page; ?>.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($data as $row) : ?>
                            <tr>
                                <?php if ($page === 'buku'): ?>
                                    <td><?= $no_urut++; ?></td>
                                    <td class="text-center">
                                        <?php if (!empty($row["sampul"])): ?>
                                            <img src="img/<?= htmlspecialchars($row["sampul"]); ?>" alt="Sampul <?= htmlspecialchars($row["judul_buku"]); ?>" 
                                                 onerror="this.onerror=null; this.src='https://placehold.co/50x75/E9ECEF/000?text=No+Cover'" 
                                                 class="img-fluid">
                                        <?php else: ?>
                                            No Cover
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row["judul_buku"]); ?></td>
                                    <td><?= htmlspecialchars($row["penulis"]); ?></td>
                                    <td><?= htmlspecialchars($row["tahun_terbit"]); ?></td>
                                    <td><?= htmlspecialchars($row["nama_kategori"]); ?></td>
                                    <td>
                                        <a href="ubah_data.php?type=buku&id=<?= $row["id_buku"]; ?>" class="btn btn-pink-custom">Ubah</a>
                                        <a href="hapus_data.php?type=buku&id=<?= $row["id_buku"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                                    </td>
                                <?php elseif ($page === 'kategori'): ?>
                                    <td><?= $no_urut++; ?></td>
                                    <td><?= htmlspecialchars($row["nama_kategori"]); ?></td>
                                    <td><?= htmlspecialchars($row["tanggal_input"]); ?></td>
                                    <td>
                                        <a href="ubah_data.php?type=kategori&id=<?= $row["id_kategori"]; ?>" class="btn btn-sm btn-info">Ubah</a>
                                        <a href="hapus_data.php?type=kategori&id=<?= $row["id_kategori"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($jumlah_halaman > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        
                        <li class="page-item <?= ($halaman_aktif <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="index.php?page=<?= $page; ?>&halaman=<?= $halaman_aktif - 1; ?>&keyword=<?= urlencode($keyword); ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>

                        <?php for ($i = 1; $i <= $jumlah_halaman; $i++): ?>
                            <li class="page-item <?= ($i == $halaman_aktif) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?page=<?= $page; ?>&halaman=<?= $i; ?>&keyword=<?= urlencode($keyword); ?>">
                                    <?= $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= ($halaman_aktif >= $jumlah_halaman) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="index.php?page=<?= $page; ?>&halaman=<?= $halaman_aktif + 1; ?>&keyword=<?= urlencode($keyword); ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

                 <f</div> <main class="mt-2">
            <footer class="navbar-pink-custom text-white py-3 mt-auto">
                <div class="container text-center">
                    <small>&copy; by.saa</small>
                </div>
            </footer>
                 </main>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>