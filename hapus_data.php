<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'function.php';

$type = $_GET['type'];
$id = (int)$_GET['id'];

if ($type === 'buku') {
    $result = hapusData('buku', 'id_buku', $id);
    $redirect_to = 'index.php?page=buku'; 
} elseif ($type === 'kategori') {
    $result = hapusData('kategori', 'id_kategori', $id);
    $redirect_to = 'index.php?page=kategori'; 
} else {
    die("Jenis data tidak valid.");
}

if ($result > 0) {
    echo "<script>alert('Data $type berhasil dihapus!'); window.location.href = '$redirect_to';</script>";
} else {
    echo "<script>alert('Data $type gagal dihapus!'); window.location.href = '$redirect_to';</script>";
}
?>