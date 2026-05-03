<?php
include 'config/koneksi.php';

// Validasi ID Produk
if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: produk.php");
    exit();
}

$id_produk = intval($_GET['id']);

// Ambil Detail Produk Utama (Menggunakan Prepared Statement demi keamanan)
$stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id_produk);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: produk.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// LOGIKA APRIORI: Cari produk yang paling sering dibeli bersamaan dengan produk ini
$query_apriori = "
    SELECT p.id_produk, p.nama_produk, p.harga, p.foto, p.tanaman, COUNT(b.id_transaksi) as frekuensi_bersama
    FROM detail_transaksi a
    JOIN detail_transaksi b ON a.id_transaksi = b.id_transaksi
    JOIN produk p ON b.id_produk = p.id_produk
    WHERE a.id_produk = ? AND b.id_produk != ?
    GROUP BY p.id_produk
    ORDER BY frekuensi_bersama DESC
    LIMIT 4
";

$stmt_apriori = mysqli_prepare($koneksi, $query_apriori);
mysqli_stmt_bind_param($stmt_apriori, "ii", $id_produk, $id_produk);
mysqli_stmt_execute($stmt_apriori);
$result_apriori = mysqli_stmt_get_result($stmt_apriori);

$rekomendasi = [];
while ($row = mysqli_fetch_assoc($result_apriori)) {
    $row['tipe_rek'] = 'apriori';
    $rekomendasi[] = $row;
}
mysqli_stmt_close($stmt_apriori);

// LOGIKA TANAMAN: Cari produk lain yang juga cocok untuk tanaman yang sama
if (!empty($produk['tanaman'])) {
    $crops_list = explode(',', $produk['tanaman']);
    $crop_filter = "";
    foreach($crops_list as $index => $c) {
        $c_clean = trim($c);
        if($index > 0) $crop_filter .= " OR ";
        $crop_filter .= "tanaman LIKE '%$c_clean%'";
    }
    
    $query_tanaman = "SELECT * FROM produk WHERE id_produk != $id_produk AND ($crop_filter) ORDER BY RAND() LIMIT 4";
    $res_tanaman = mysqli_query($koneksi, $query_tanaman);
    while ($row = mysqli_fetch_assoc($res_tanaman)) {
        // Cek apakah sudah ada di rekomendasi apriori
        $exists = false;
        foreach($rekomendasi as $rek) {
            if($rek['id_produk'] == $row['id_produk']) {
                $exists = true;
                break;
            }
        }
        if(!$exists) {
            $row['tipe_rek'] = 'tanaman';
            $rekomendasi[] = $row;
        }
    }
}

// Muat tampilan (View)
include 'views/detail_produk.view.php';
?>
