<?php
include 'config/koneksi.php';

// 1. Sanitasi Input Utama
$nama = htmlspecialchars(trim($_POST['nama']));
$username = htmlspecialchars(trim($_POST['username']));
$password = trim($_POST['password']);
$konfirmasi_password = trim($_POST['konfirmasi_password']);
$kode_keamanan = trim($_POST['kode_keamanan']);

// 2. Validasi Server-Side: Pastikan form tidak di-bypass (kosong)
if (empty($nama) || empty($username) || empty($password) || empty($kode_keamanan)) {
    header("location: register.php?pesan=kosong");
    exit();
}

// AMBIL KODE RAHASIA DARI DATABASE (Dengan Prepared Statement opsional, tapi aman karena kita tidak kirim variabel user)
$query_kode = mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan WHERE nama_pengaturan='kode_pendaftaran'");
$data_kode = mysqli_fetch_assoc($query_kode);
$KODE_RAHASIA = $data_kode['nilai_pengaturan'];

// 3. Cek Kode Keamanan
if ($kode_keamanan !== $KODE_RAHASIA) {
    header("location: register.php?pesan=kode_salah");
    exit();
}

// 4. Cek Konfirmasi Password
if ($password !== $konfirmasi_password) {
    header("location: register.php?pesan=password_tidak_sama");
    exit();
}

// 5. Cek apakah username sudah ada (Prepared Statement)
$stmt_cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt_cek, "s", $username);
mysqli_stmt_execute($stmt_cek);
mysqli_stmt_store_result($stmt_cek);

if (mysqli_stmt_num_rows($stmt_cek) > 0) {
    mysqli_stmt_close($stmt_cek);
    header("location: register.php?pesan=username_ada");
    exit();
}
mysqli_stmt_close($stmt_cek);

// 6. Hash Password (Keamanan Modern)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$level = 'admin'; // Hardcode karena yang mendaftar di sini pasti admin staff

// 7. Simpan ke Database (Prepared Statement untuk INSERT)
$stmt_insert = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, username, password, level) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt_insert, "ssss", $nama, $username, $hashed_password, $level);

if (mysqli_stmt_execute($stmt_insert)) {
    mysqli_stmt_close($stmt_insert);
    header("location: login.php?pesan=berhasil_daftar");
    exit();
} else {
    mysqli_stmt_close($stmt_insert);
    header("location: register.php?pesan=gagal");
    exit();
}
?>
