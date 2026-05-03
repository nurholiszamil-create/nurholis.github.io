<?php
$k = mysqli_connect('localhost', 'root', '', 'toko_tani');
$r = mysqli_query($k, 'SELECT nama_produk, tanaman FROM produk LIMIT 20');
while($row = mysqli_fetch_assoc($r)) echo $row['nama_produk'] . " -> " . $row['tanaman'] . "\n";
?>
