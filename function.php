<?php
// ------------------------------------
// konfigurasi database
// ------------------------------------
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db   = "simbs_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// ------------------------------------
// FUNGSI UMUM
// ------------------------------------

// fungsi query
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

// fungsi upload file (FIXED: Penanganan File Upload)
function upload() {
    $namaFile = $_FILES['sampul']['name'];
    $ukuranFile = $_FILES['sampul']['size'];
    $error = $_FILES['sampul']['error'];
    $tmpName = $_FILES['sampul']['tmp_name'];

    // Jika tidak ada file diupload (Error code 4)
    if ($error === 4) {
        return ""; // Kembalikan string kosong
    }
    
    // Jika terjadi error saat upload (selain error 4)
    if ($error !== 0) {
        // Tampilkan pesan error umum
        echo "<script>alert('Terjadi kesalahan saat mengunggah file. Kode error: $error');</script>";
        return false;
    }

    // Cek apakah yang diupload adalah gambar
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));
    
    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Yang Anda upload bukan gambar! Hanya JPG, JPEG, PNG, GIF yang diizinkan.');</script>";
        return false;
    }

    // Cek jika ukuran terlalu besar (Maksimal 2MB)
    if ($ukuranFile > 2000000) { 
        echo "<script>alert('Ukuran gambar terlalu besar! Maksimal 2MB.');</script>";
        return false;
    }

    // Lolos pengecekan, buat nama file baru yang unik
    $namaFileBaru = uniqid() . '.' . $ekstensiFile;

    // Pindahkan file ke folder tujuan. PASTIKAN FOLDER 'img/' ADA.
    if (move_uploaded_file($tmpName, 'img/' . $namaFileBaru)) {
        return $namaFileBaru; // Berhasil, kembalikan nama file
    } else {
        echo "<script>alert('Gagal memindahkan file ke direktori tujuan!');</script>";
        return false;
    }
}


// ------------------------------------
// FUNGSI OTENTIKASI (TIDAK BERUBAH)
// ------------------------------------

function register($data) {
    global $koneksi;
    $username = strtolower(stripslashes($data["username"]));
    $email = $data["email"];
    $password = mysqli_real_escape_string($koneksi, $data["password"]);
    
    $cek_user = query("SELECT username, email FROM user WHERE username = '$username' OR email = '$email'");
    if (!empty($cek_user)) {
        return "username_exist"; 
    }
    
    if (strlen($data["password"]) < 8) {
        return "password_length"; 
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO user VALUES('', '$username', '$email', '$password_hash', NOW())";
    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}


// ------------------------------------
// FUNGSI CRUD KATEGORI (FIXED)
// ------------------------------------

function tambahKategori($data) {
    global $koneksi;
    $nama_kategori = htmlspecialchars($data["nama_kategori"]);
    $cek_kategori = query("SELECT nama_kategori FROM kategori WHERE nama_kategori = '$nama_kategori'");
    if (!empty($cek_kategori)) { return 0; } 
    // FIXED: Menggunakan $nama_kategori (bukan $kategori)
    $query = "INSERT INTO kategori VALUES('', '$nama_kategori', NOW())";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

function ubahKategori($data) {
    global $koneksi;
    $id = $data["id_kategori"];
    $nama_kategori = htmlspecialchars($data["nama_kategori"]);
    $cek_kategori = query("SELECT nama_kategori FROM kategori WHERE nama_kategori = '$nama_kategori' AND id_kategori != $id");
    if (!empty($cek_kategori)) { return 0; } 
    $query = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = $id";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}


// ------------------------------------
// FUNGSI CRUD BUKU (FIXED: HILANGKAN STOK)
// ------------------------------------

function tambahBuku($data) {
    global $koneksi;
    $judul = htmlspecialchars($data["judul_buku"]);
    $penulis = htmlspecialchars($data["penulis"]);
    $tahun = htmlspecialchars($data["tahun_terbit"]);
    $kategori_id = htmlspecialchars($data["id_kategori"]);
    // Data sampul didapat dari $_POST yang diisi oleh fungsi upload()
    $sampul = htmlspecialchars($data["sampul"]); 
    
    // FIXED: Menghilangkan kolom stok dari query
    $query = "INSERT INTO buku 
              (judul_buku, penulis, tahun_terbit, id_kategori, sampul, tgl_input) 
              VALUES('$judul', '$penulis', '$tahun', '$kategori_id', '$sampul', NOW())";
              
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}


function ubahBuku($data) {
    global $koneksi;
    $id = $data["id_buku"];
    $judul = htmlspecialchars($data["judul_buku"]);
    $penulis = htmlspecialchars($data["penulis"]);
    $tahun = htmlspecialchars($data["tahun_terbit"]);
    $kategori_id = htmlspecialchars($data["id_kategori"]);
    
    // FIXED: Menghilangkan kolom stok dari query UPDATE
    $query = "UPDATE buku SET 
                judul_buku = '$judul', 
                penulis = '$penulis', 
                tahun_terbit = '$tahun', 
                id_kategori = '$kategori_id' 
              WHERE id_buku = $id";
              
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

// fungsi hapus data (TIDAK BERUBAH)
function hapusData($table, $id_name, $id) {
    global $koneksi;
    $query = "DELETE FROM $table WHERE $id_name = $id";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
?>