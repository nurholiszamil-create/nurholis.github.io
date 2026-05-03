<?php 
session_start();
include 'config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Produk Ahli | Aulia Tani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- NAVIGATION -->
    <nav class="fixed top-0 left-0 right-0 z-[100] glass-nav border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-5 flex items-center justify-between">
            <div class="flex items-center gap-4 group cursor-pointer" onclick="window.location.href='index.php'">
                <div class="bg-emerald-600 p-2.5 rounded-2xl text-white shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform">
                    <i class="fas fa-leaf text-lg"></i>
                </div>
                <span class="text-xl font-extrabold text-emerald-950 tracking-tighter">Aulia<span class="text-amber-500">Tani</span></span>
            </div>
            
            <div class="hidden md:flex gap-12 items-center">
                <div class="flex gap-8 font-bold text-[10px] uppercase tracking-[0.2em] text-slate-500/80">
                    <a href="index.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Home</a>
                    <a href="belanja.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Belanja</a>
                    <a href="layanan.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Layanan</a>
                    <a href="informasi.php" class="text-emerald-600 relative after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Informasi</a>
                </div>
                
                <div class="h-6 w-px bg-slate-100 mx-2"></div>

                <?php if(isset($_SESSION['login'])): ?>
                <a href="admin/dashboard.php" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-xl shadow-slate-200">
                    Dashboard
                </a>
                <?php endif; ?>

                <!-- CART NAV ICON -->
                <a href="keranjang.php" class="relative group">
                    <div class="w-11 h-11 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fas fa-shopping-basket text-sm"></i>
                    </div>
                    <span id="cart-count-nav" class="<?= (isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0) ? '' : 'hidden' ?> absolute -top-2 -right-2 bg-rose-500 text-white text-[9px] font-black w-6 h-6 rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                        <?= isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0 ?>
                    </span>
                </a>
                <!-- MOBILE MENU BUTTON -->
                <button onclick="toggleMobileMenu()" class="md:hidden w-11 h-11 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 transition-all">
                    <i class="fas fa-bars text-sm" id="menu-icon"></i>
                </button>
            </div>
        </div>

        <!-- MOBILE MENU OVERLAY -->
        <div id="mobile-menu" class="fixed inset-0 z-[110] bg-white translate-x-full transition-transform duration-500 ease-in-out md:hidden">
            <div class="p-8 flex flex-col h-full">
                <div class="flex items-center justify-between mb-16">
                    <div class="flex items-center gap-4">
                        <div class="bg-emerald-600 p-2.5 rounded-2xl text-white">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <span class="text-xl font-extrabold text-emerald-950">Aulia<span class="text-amber-500">Tani</span></span>
                    </div>
                    <button onclick="toggleMobileMenu()" class="w-11 h-11 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-600">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                <div class="flex flex-col gap-8 flex-1">
                    <a href="index.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Home</a>
                    <a href="belanja.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Belanja</a>
                    <a href="layanan.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Layanan</a>
                    <a href="informasi.php" class="text-3xl font-black text-emerald-600">Informasi</a>
                </div>

                <div class="mt-auto pt-10 border-t border-slate-100 flex flex-col gap-4">
                    <?php if(isset($_SESSION['login'])): ?>
                    <a href="admin/dashboard.php" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-center uppercase tracking-widest">Dashboard</a>
                    <?php endif; ?>
                    <a href="keranjang.php" class="w-full py-4 bg-emerald-600 text-white rounded-2xl font-black text-center uppercase tracking-widest flex items-center justify-center gap-3">
                        <i class="fas fa-shopping-basket"></i> Keranjang Belanja
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-emerald-950 text-white pt-40 pb-24 px-12 text-center relative overflow-hidden">
        <div class="relative z-10">
            <span class="inline-block px-4 py-1.5 bg-amber-500/20 text-amber-400 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-6">Expert Guide</span>
            <h1 class="text-4xl md:text-5xl font-black mb-6 tracking-tight">Rekomendasi Produk <span class="text-emerald-400">Terbaik</span></h1>
            <p class="text-emerald-100/60 text-lg max-w-3xl mx-auto font-medium">Panduan pemilihan produk mulai dari kualitas Premium hingga Reguler untuk hasil panen yang optimal.</p>
        </div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-800 rounded-full blur-[100px] opacity-20"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-600 rounded-full blur-[100px] opacity-20"></div>
    </header>

    <main class="px-6 md:px-12 py-24 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY harga DESC");
            if(mysqli_num_rows($query) > 0) {
                while($data = mysqli_fetch_array($query)){
                    $nama = $data['nama_produk'];
                    $harga = $data['harga'];
                    $kategori = $data['kategori'];
                    $fungsi = !empty($data['fungsi']) ? $data['fungsi'] : "Belum ada informasi khasiat spesifik.";
                    $tanaman = !empty($data['tanaman']) ? $data['tanaman'] : "Berbagai jenis tanaman umum.";
                    $cara_pakai = !empty($data['cara_pakai']) ? $data['cara_pakai'] : "Silakan konsultasikan dosis pemakaian kepada kami.";
                    $foto = !empty($data['foto']) ? 'assets/img/produk/'.$data['foto'] : 'https://images.unsplash.com/photo-1530507629858-e4977d30e9e0?auto=format&fit=crop&w=400&q=80';

                    // Icon Logic based on kategori
                    $icon = "info-circle";
                    if ($kategori == 'Benih Tanaman') $icon = "seedling";
                    else if ($kategori == 'Pupuk & Nutrisi') $icon = "flask";
                    else if ($kategori == 'Alat Pertanian') $icon = "tools";
                    else if ($kategori == 'Pestisida') $icon = "bug";
                    else if ($kategori == 'Produk Organik') $icon = "leaf";
            ?>
            <div class="bg-white rounded-[3rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col group">
                <div class="h-64 bg-white relative overflow-hidden flex items-center justify-center p-4">
                    <img src="<?= $foto ?>" 
                         class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-700" 
                         alt="<?= $nama ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1530507629858-e4977d30e9e0?auto=format&fit=crop&w=400&q=80'">
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-8">
                        <span class="px-4 py-2 bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-black rounded-2xl uppercase tracking-widest shadow-xl backdrop-blur-md bg-opacity-90">
                            <?= $kategori ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-8 flex-1 flex flex-col">
                    <div class="mb-4">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-4 tracking-tight group-hover:text-emerald-600 transition"><?= $nama ?></h2>
                        
                        <div class="space-y-4 mb-4 bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-bullseye text-emerald-500 mt-1"></i>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Khasiat / Fungsi</p>
                                    <p class="text-xs font-medium text-slate-700 leading-snug"><?= $fungsi ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <i class="fas fa-leaf text-amber-500 mt-1"></i>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Cocok Untuk</p>
                                    <p class="text-xs font-medium text-slate-700 leading-snug"><?= $tanaman ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <i class="fas fa-vial text-blue-500 mt-1"></i>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Cara Pakai / Dosis</p>
                                    <p class="text-xs font-medium text-slate-700 leading-snug"><?= $cara_pakai ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-auto pt-6 border-t border-slate-100">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Estimasi Harga</p>
                                <p class="text-xl font-black text-emerald-600 tracking-tighter">Rp <?= number_format($harga, 0, ',', '.'); ?></p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-xl shadow-sm">
                                <i class="fas fa-<?= $icon ?>"></i>
                            </div>
                        </div>
                        <a href="https://wa.me/6285320476116?text=Halo%20Aulia%20Tani,%20saya%20ingin%20konsultasi%20mengenai%20penggunaan%20produk%20<?= urlencode($nama) ?>" target="_blank" 
                           class="w-full py-4 bg-emerald-600 text-white rounded-2xl text-[11px] font-black flex items-center justify-center gap-3 hover:bg-emerald-700 transition shadow-lg shadow-emerald-100 uppercase tracking-widest active:scale-95">
                            <i class="fab fa-whatsapp text-lg"></i> Tanya Cara Pakai
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                } 
            } else {
                echo "<div class='col-span-full text-center py-20 text-slate-400 font-medium italic'>Belum ada data produk untuk ditampilkan.</div>";
            }
            ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 pt-24 pb-12 text-slate-400 px-6 md:px-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-16 mb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-3 text-white mb-8">
                        <div class="bg-emerald-600 p-2 rounded-xl text-white">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <span class="text-2xl font-black tracking-tight">Aulia<span class="text-amber-500">Tani</span></span>
                    </div>
                    <p class="text-sm leading-relaxed mb-8">Platform digital terpercaya untuk penyedia sarana produksi pertanian berkualitas bagi petani Indonesia modern.</p>
                    <div class="flex gap-4">
                        <a href="https://facebook.com/auliatani" target="_blank" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-emerald-600 text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com/auliatani" target="_blank" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-emerald-600 text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/6285320476116" target="_blank" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-emerald-600 text-white transition"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-black mb-8 uppercase text-xs tracking-widest">Menu Cepat</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="index.php" class="hover:text-emerald-500 transition">Beranda</a></li>
                        <li><a href="belanja.php" class="hover:text-emerald-500 transition">Katalog Belanja</a></li>

                        <li><a href="informasi.php" class="hover:text-emerald-500 transition">Panduan Fungsi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-black mb-8 uppercase text-xs tracking-widest">Layanan</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="layanan.php#konsultasi" class="hover:text-emerald-500 transition">Konsultasi Tani</a></li>
                        <li><a href="layanan.php#panduan" class="hover:text-emerald-500 transition">Panduan Budidaya</a></li>
                        <li><a href="layanan.php#kemitraan" class="hover:text-emerald-500 transition">Program Kemitraan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-black mb-8 uppercase text-xs tracking-widest">Kontak</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-emerald-500 mt-1"></i>
                            <span>Jl. Karya Bakti Sukamelang, Subang, Jawa Barat, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-emerald-500"></i>
                            <span>+6285320476116 </span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-emerald-500"></i>
                            <span>halo@auliatani.co.id</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-12 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-xs font-medium uppercase tracking-widest">&copy; 2026 Aulia Tani. All Rights Reserved.</p>
                <div class="flex gap-8 text-[10px] font-black uppercase tracking-widest items-center">
                    <a href="privacy_policy.php" class="hover:text-white transition">Privacy Policy</a>
                    <a href="terms_of_service.php" class="hover:text-white transition">Terms of Service</a>
                    <span class="h-4 w-[1px] bg-slate-700"></span>
                    <a href="login.php" class="text-slate-700 hover:text-emerald-500 transition flex items-center gap-2">
                        <i class="fas fa-lock text-[8px]"></i> Staff Portal
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MOBILE MENU SCRIPT -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const body = document.body;
            if (menu.classList.contains('translate-x-full')) {
                menu.classList.remove('translate-x-full');
                menu.classList.add('translate-x-0');
                body.style.overflow = 'hidden';
            } else {
                menu.classList.remove('translate-x-0');
                menu.classList.add('translate-x-full');
                body.style.overflow = 'auto';
            }
        }
    </script>
</body>
</html>
