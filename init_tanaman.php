<?php
$k = mysqli_connect('localhost', 'root', '', 'toko_tani');

$mappings = [
    'Abacel' => 'Padi, Jagung, Cabai, Bawang, Kacang',
    'Abition' => 'Sayuran, Tomat, Cabai, Kacang',
    'Avidor' => 'Padi, Cabai, Jagung, Bawang',
    'Alika' => 'Padi, Jagung, Kedelai, Kacang',
    'Antrakol' => 'Cabai, Tomat, Bawang, Padi, Kacang',
    'Amistartop' => 'Padi, Jagung, Bawang, Kacang',
    'Anggun' => 'Padi, Jagung',
    'Arrow' => 'Padi, Jagung',
    'Bentan' => 'Padi, Sayuran',
    'Besvidor' => 'Cabai, Tomat, Sayuran, Kacang'
];

foreach ($mappings as $name => $plants) {
    mysqli_query($k, "UPDATE produk SET tanaman = '$plants' WHERE nama_produk LIKE '%$name%'");
}

echo "Successfully mapped sample plants (including Kacang) to products.";
?>
