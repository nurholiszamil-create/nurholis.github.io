<?php
session_start();
include 'config/koneksi.php';

// 1. Sanitasi Input (menghapus spasi berlebih dan tag HTML)
$username = htmlspecialchars(trim($_POST['username']));
$password = trim($_POST['password']); // Password jangan di-htmlspecialchars agar karakter khusus bisa dipakai

// 2. Validasi Server-Side (Cek kekosongan)
if (empty($username) || empty($password)) {
    header("location: login.php?pesan=kosong");
    exit();
}

// 3. Prepared Statement (Mencegah SQL Injection)
$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($data = mysqli_fetch_assoc($result)) {
    // Verifikasi password yang sudah dihash
    if (password_verify($password, $data['password'])) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['login'] = true;
        $_SESSION['level'] = $data['level'];
        
        mysqli_stmt_close($stmt);
        header("location: admin/dashboard.php");
        exit();
    } else {
        mysqli_stmt_close($stmt);
        header("location: login.php?pesan=gagal");
        exit();
    }
} else {
    mysqli_stmt_close($stmt);
    header("location: login.php?pesan=gagal");
    exit();
}
?>