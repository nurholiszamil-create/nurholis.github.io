<?php
session_start();
include 'config/koneksi.php';

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Ambil ID Produk dari GET
$id_produk = isset($_GET['id']) ? $_GET['id'] : null;

if ($id_produk) {
    // Cek apakah produk valid
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
    $p = mysqli_fetch_assoc($query);

    if ($p) {
        // Jika sudah ada di keranjang, tambah qty
        if (isset($_SESSION['keranjang'][$id_produk])) {
            $_SESSION['keranjang'][$id_produk]++;
        } else {
            // Jika belum ada, set qty = 1
            $_SESSION['keranjang'][$id_produk] = 1;
        }
        
        $_SESSION['success_msg'] = "Produk " . $p['nama_produk'] . " berhasil ditambahkan!";
    }
}

// Redirect kembali ke halaman belanja
header("Location: belanja.php");
exit();
?>
