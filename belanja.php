<?php
session_start();
include 'config/koneksi.php';

// --- BAGIAN LOGIC (CONTROLLER) ---

// 1. Ambil Parameter Input (GET)
$cari_raw = isset($_GET['cari']) ? $_GET['cari'] : '';
$kategori_raw = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$tanaman_raw = isset($_GET['tanaman']) ? $_GET['tanaman'] : '';

// 2. Sanitasi Input untuk Database
$cari = mysqli_real_escape_string($koneksi, $cari_raw);
$kategori_filter = mysqli_real_escape_string($koneksi, $kategori_raw);
$tanaman_filter = mysqli_real_escape_string($koneksi, $tanaman_raw);

// 3. Persiapan Variabel untuk View
$active_cat = $kategori_raw;
$active_tanaman = $tanaman_raw;
$search_query = $cari_raw;
$crops = ['Padi', 'Jagung', 'Cabai', 'Tomat', 'Bawang', 'Sayuran', 'Lainnya'];
$categories = ['Semua', 'Benih Tanaman', 'Pupuk & Nutrisi', 'Pestisida', 'Alat Pertanian'];

// Expert Logic Check
$is_konsultasi = (!empty($cari) || !empty($tanaman_filter));

// 4. Query & Grouping Produk
$produk_per_kategori = [];
$produk_lainnya = [];
$total_found = 0;

// Base SQL
$sql = "SELECT * FROM produk WHERE 1=1";
if(!empty($cari)) {
    $sql .= " AND (nama_produk LIKE '%$cari%' OR kategori LIKE '%$cari%' OR tanaman LIKE '%$cari%')";
}
if(!empty($kategori_filter)) {
    $sql .= " AND kategori = '$kategori_filter'";
}
if(!empty($tanaman_filter)) {
    $sql .= " AND tanaman LIKE '%$tanaman_filter%'";
}

// Order by category sequence for Expert Mode
if($is_konsultasi) {
    $sql .= " ORDER BY FIELD(kategori, 'Benih Tanaman', 'Pupuk & Nutrisi', 'Pestisida', 'Alat Pertanian')";
} else {
    $sql .= " ORDER BY id_produk DESC";
}

$res = mysqli_query($koneksi, $sql);
while($p = mysqli_fetch_assoc($res)) {
    $total_found++;
    $cat = $p['kategori'];
    if($is_konsultasi) {
        // In consultation mode, we group by Stage-friendly names if needed, 
        // but the view handles the stage naming based on $cat_name.
        $produk_per_kategori[$cat][] = $p;
    } else {
        // Normal mode: Group by category
        $produk_per_kategori[$cat][] = $p;
    }
}

// 5. APRIORI RECOMMENDATIONS (Sering Dibeli Bersama)
$recommendations = [];
$q_rules = mysqli_query($koneksi, "SELECT a.id_produk as p1, b.id_produk as p2, 
                                     p1.nama_produk as nama1, p2.nama_produk as nama2,
                                     p1.harga as harga1, p2.harga as harga2,
                                     p1.foto as foto1, p2.foto as foto2,
                                     COUNT(*) as frekuensi
                                     FROM detail_transaksi a
                                     JOIN detail_transaksi b ON a.id_transaksi = b.id_transaksi
                                     JOIN produk p1 ON a.id_produk = p1.id_produk
                                     JOIN produk p2 ON b.id_produk = p2.id_produk
                                     WHERE a.id_produk < b.id_produk
                                     GROUP BY a.id_produk, b.id_produk
                                     ORDER BY frekuensi DESC LIMIT 3");
if($q_rules) {
    while($row = mysqli_fetch_assoc($q_rules)) {
        $recommendations[] = $row;
    }
}

// --- LOAD VIEW ---
include 'views/belanja.view.php';
?>
