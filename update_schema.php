<?php
include 'config/koneksi.php';

// 1. Buat Tabel Log Aktivitas
$sql_log = "CREATE TABLE IF NOT EXISTS log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    tgl_log DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_admin INT,
    nama_admin VARCHAR(100),
    aksi VARCHAR(100),
    keterangan TEXT
)";

if (mysqli_query($koneksi, $sql_log)) {
    echo "Tabel log_aktivitas berhasil disiapkan.<br>";
}

// 2. Tambah Kolom Audit di Tabel Produk (Jika belum ada)
$check_column = mysqli_query($koneksi, "SHOW COLUMNS FROM produk LIKE 'updated_at'");
if (mysqli_num_rows($check_column) == 0) {
    $sql_alter = "ALTER TABLE produk 
                  ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                  ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  ADD COLUMN updated_by VARCHAR(100) DEFAULT 'System'";
    mysqli_query($koneksi, $sql_alter);
    echo "Kolom audit pada tabel produk berhasil ditambahkan.<br>";
}

echo "<br>Sistem Audit Log siap digunakan. Silakan hapus file ini demi keamanan.";
?>
