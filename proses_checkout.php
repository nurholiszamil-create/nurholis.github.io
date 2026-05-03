<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    header("Location: belanja.php");
    exit();
}

// 1. Ambil Data Pembeli
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$tgl = date('Y-m-d H:i:s');

// --- VALIDASI STOK (SISTEM KONTROL) ---
$error_stok = [];
foreach ($_SESSION['keranjang'] as $id => $qty) {
    $q_check = mysqli_query($koneksi, "SELECT nama_produk, stok FROM produk WHERE id_produk = '$id'");
    $p_check = mysqli_fetch_assoc($q_check);
    
    if ($p_check['stok'] < $qty) {
        $error_stok[] = $p_check['nama_produk'] . " (Sisa: " . $p_check['stok'] . ")";
    }
}

// Jika ada stok yang tidak cukup, batalkan transaksi
if (!empty($error_stok)) {
    $msg = "Maaf, transaksi gagal karena stok tidak mencukupi untuk item berikut:\\n" . implode("\\n", $error_stok);
    echo "<script>
        alert('$msg');
        window.location.href = 'keranjang.php';
    </script>";
    exit();
}

// --- LANJUT PROSES JIKA STOK AMAN ---

// Hitung Grand Total
$grand_total = 0;
foreach ($_SESSION['keranjang'] as $id => $qty) {
    $q = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id_produk = '$id'");
    $p = mysqli_fetch_assoc($q);
    $grand_total += ($p['harga'] * $qty);
}

// 2. Simpan ke Tabel Transaksi
$insert_t = mysqli_query($koneksi, "INSERT INTO transaksi (tgl_transaksi, nama_pembeli, total_bayar) 
                                     VALUES ('$tgl', '$nama', '$grand_total')");
$id_transaksi = mysqli_insert_id($koneksi);

// AUDIT LOG
$keterangan_log = "Transaksi baru #".str_pad($id_transaksi, 4, '0', STR_PAD_LEFT)." oleh " . $nama;
mysqli_query($koneksi, "INSERT INTO log_aktivitas (nama_admin, aksi, keterangan) VALUES ('System', 'TRANSAKSI BARU', '$keterangan_log')");

// 3. Simpan Detail & Potong Stok
$wa_items = "";
foreach ($_SESSION['keranjang'] as $id => $qty) {
    $q_p = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
    $p = mysqli_fetch_assoc($q_p);
    
    $harga = $p['harga'];
    $wa_items .= "- " . $p['nama_produk'] . " (x" . $qty . ")\n";

    // Simpan Detail
    mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_produk, qty) 
                             VALUES ('$id_transaksi', '$id', '$qty')");
    
    // POTONG STOK OTOMATIS
    mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE id_produk = '$id'");
}

// 4. Bersihkan Keranjang
unset($_SESSION['keranjang']);

// 5. Redirect ke WhatsApp dengan Ringkasan
$wa_msg = "*PESANAN BARU - AULIA TANI*\n";
$wa_msg .= "--------------------------------\n";
$wa_msg .= "No. Invoice: #".str_pad($id_transaksi, 4, '0', STR_PAD_LEFT)."\n";
$wa_msg .= "Nama: ".$nama."\n";
$wa_msg .= "Alamat: ".$alamat."\n";
$wa_msg .= "--------------------------------\n";
$wa_msg .= "Daftar Belanja:\n".$wa_items;
$wa_msg .= "--------------------------------\n";
$wa_msg .= "*TOTAL: Rp ".number_format($grand_total, 0, ',', '.')."*\n\n";
$wa_msg .= "Mohon segera diproses ya, terima kasih!";

$wa_url = "https://wa.me/6285320476116?text=" . urlencode($wa_msg);

echo "<script>
    alert('Pesanan Berhasil Dicatat! Stok Otomatis Berkurang.');
    window.location.href = '$wa_url';
</script>";
?>
