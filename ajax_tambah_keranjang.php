<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$id_produk = isset($_GET['id']) ? $_GET['id'] : null;
$success = false;
$message = "";
$total_items = 0;

if ($id_produk) {
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
    $p = mysqli_fetch_assoc($query);

    if ($p) {
        $current_in_cart = isset($_SESSION['keranjang'][$id_produk]) ? $_SESSION['keranjang'][$id_produk] : 0;
        
        // SISTEM KONTROL: Cek stok tersedia
        if ($p['stok'] > $current_in_cart) {
            if (isset($_SESSION['keranjang'][$id_produk])) {
                $_SESSION['keranjang'][$id_produk]++;
            } else {
                $_SESSION['keranjang'][$id_produk] = 1;
            }
            
            $success = true;
            $message = "Produk " . $p['nama_produk'] . " berhasil ditambahkan!";
        } else {
            $success = false;
            $message = "Maaf, stok " . $p['nama_produk'] . " tidak mencukupi!";
        }
    }
}

$total_items = array_sum($_SESSION['keranjang']);

header('Content-Type: application/json');
echo json_encode([
    'success' => $success,
    'message' => $message,
    'total_items' => $total_items
]);
?>
