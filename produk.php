<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | Aulia Tani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- NAVIGATION -->
    <nav class="fixed top-0 left-0 right-0 z-[100] glass-nav border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-600 p-2.5 rounded-2xl text-white shadow-lg shadow-emerald-200">
                    <i class="fas fa-leaf text-lg"></i>
                </div>
                <span class="text-xl font-extrabold text-emerald-900 tracking-tighter">Aulia<span class="text-amber-500">Tani</span></span>
            </div>
            
            <div class="hidden md:flex gap-10 items-center">
                <div class="flex gap-8 font-bold text-[11px] uppercase tracking-[0.2em] text-slate-500/80">
                    <a href="index.php" class="hover:text-emerald-600 transition">Home</a>
                    <a href="belanja.php" class="hover:text-emerald-600 transition">Belanja</a>
                    <a href="produk.php" class="text-emerald-600 relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600">Produk</a>
                    <a href="layanan.php" class="hover:text-emerald-600 transition">Layanan</a>
                    <a href="informasi.php" class="hover:text-emerald-600 transition">Informasi</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-emerald-900 text-white pt-32 pb-16 px-12 text-center relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">Katalog Produk</h1>
            <p class="text-emerald-100/70 text-lg max-w-2xl mx-auto font-medium">Solusi sarana produksi pertanian berkualitas untuk hasil panen maksimal.</p>
        </div>
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-800 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-emerald-700 rounded-full blur-3xl opacity-50"></div>
    </header>

    <main class="max-w-7xl mx-auto px-6 md:px-12 py-12 min-h-screen">
        
        <!-- CATEGORY FILTER -->
        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-sm font-black uppercase tracking-[0.2em] text-slate-400">Pilih Kategori</h2>
                <?php if(isset($_GET['kategori']) || isset($_GET['cari'])): ?>
                    <a href="produk.php" class="text-xs font-bold text-rose-500 hover:text-rose-600 transition flex items-center gap-1">
                        <i class="fas fa-times-circle"></i> RESET FILTER
                    </a>
                <?php endif; ?>
            </div>
            <div class="flex gap-4 overflow-x-auto pb-4 hide-scrollbar">
                <?php
                $active_cat = isset($_GET['kategori']) ? $_GET['kategori'] : '';
                $categories = [
                    ['nama' => 'Semua', 'icon' => 'fas fa-th-large', 'slug' => ''],
                    ['nama' => 'Benih Tanaman', 'icon' => 'fas fa-seedling', 'slug' => 'Benih Tanaman'],
                    ['nama' => 'Pupuk & Nutrisi', 'icon' => 'fas fa-flask', 'slug' => 'Pupuk & Nutrisi'],
                    ['nama' => 'Alat Pertanian', 'icon' => 'fas fa-tools', 'slug' => 'Alat Pertanian'],
                    ['nama' => 'Pestisida', 'icon' => 'fas fa-bug', 'slug' => 'Pestisida'],
                    ['nama' => 'Produk Organik', 'icon' => 'fas fa-leaf', 'slug' => 'Produk Organik']
                ];
                
                foreach($categories as $cat):
                    $is_active = ($active_cat == $cat['slug']);
                ?>
                <a href="produk.php?kategori=<?= urlencode($cat['slug']) ?>" 
                   class="flex-none px-6 py-4 rounded-3xl border transition-all duration-300 flex items-center gap-3 font-bold text-sm
                   <?= $is_active ? 'bg-emerald-600 border-emerald-600 text-white shadow-lg shadow-emerald-200 scale-105' : 'bg-white border-slate-100 text-slate-500 hover:border-emerald-300 hover:text-emerald-600' ?>">
                    <i class="<?= $cat['icon'] ?> <?= $is_active ? 'text-white' : 'text-emerald-500' ?>"></i>
                    <?= $cat['nama'] ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php 
        $cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
        if(!empty($cari)): 
        ?>
            <div class="mb-10">
                <span class="px-6 py-2 bg-emerald-100 text-emerald-800 rounded-full font-bold text-sm">
                    Hasil pencarian: "<?= htmlspecialchars($cari) ?>"
                </span>
            </div>
        <?php endif; ?>

        <!-- PRODUCT GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $sql = "SELECT * FROM produk WHERE 1=1";
            if(!empty($cari)) {
                $sql .= " AND nama_produk LIKE '%$cari%'";
            }
            if(!empty($active_cat)) {
                $sql .= " AND kategori = '$active_cat'";
            }
            $sql .= " ORDER BY id_produk DESC";
            
            $query = mysqli_query($koneksi, $sql);
            if(mysqli_num_rows($query) > 0) {
                while($data = mysqli_fetch_array($query)){
                    $foto_produk = !empty($data['foto']) ? 'assets/img/produk/'.$data['foto'] : 'https://images.unsplash.com/photo-1592840331052-16e15c2c6f95?auto=format&fit=crop&w=400&q=80';
            ?>
            <div class="bg-white p-5 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 group flex flex-col">
                <div class="relative aspect-square rounded-[2rem] overflow-hidden mb-6">
                    <img src="<?= $foto_produk ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="<?= $data['nama_produk'] ?>">
                    <?php if(!empty($data['kategori'])): ?>
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-sm text-emerald-700 text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-widest shadow-sm">
                            <?= $data['kategori'] ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="px-2 flex-1">
                    <h3 class="font-black text-slate-800 text-lg leading-tight mb-2"><?= $data['nama_produk'] ?></h3>
                    <p class="text-[11px] text-slate-400 font-medium line-clamp-2 mb-4 leading-relaxed"><?= $data['deskripsi'] ?></p>
                    <p class="text-emerald-600 font-black text-xl mb-3">Rp <?= number_format($data['harga'], 0, ',', '.') ?></p>
                    <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest border-t border-slate-50 pt-3">
                        <span>Stok: <?= $data['stok'] ?> <?= $data['satuan'] ?></span>
                        <span class="text-emerald-500"><i class="fas fa-check-circle mr-1"></i> Ready</span>
                    </div>
                </div>
                
                <div class="mt-6">
                    <a href="https://wa.me/6285320476116?text=Halo%20Aulia%20Tani,%20saya%20ingin%20memesan%20<?= urlencode($data['nama_produk']) ?>" target="_blank" 
                       class="w-full py-4 bg-emerald-600 text-white rounded-2xl text-[10px] font-black flex items-center justify-center gap-2 hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition-all active:scale-95">
                        <i class="fab fa-whatsapp text-sm"></i> PESAN SEKARANG
                    </a>
                </div>
            </div>
            <?php 
                } 
            } else {
                ?>
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-slate-400 max-w-xs mx-auto">Coba hapus filter atau gunakan kata kunci lain untuk menemukan apa yang Anda cari.</p>
                </div>
                <?php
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
                        <li><a href="produk.php" class="hover:text-emerald-500 transition">Daftar Produk</a></li>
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

</body>
</html>
