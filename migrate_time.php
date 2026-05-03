<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'toko_tani');
$res = mysqli_query($koneksi, "ALTER TABLE transaksi MODIFY COLUMN tgl_transaksi DATETIME");
if ($res) echo "Success: Changed to DATETIME";
else echo "Failed: " . mysqli_error($koneksi);
?>
