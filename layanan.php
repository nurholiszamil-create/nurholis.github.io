<?php 
session_start();
// --- KONFIGURASI GAMBAR LAYANAN ---
// Ganti nama file di bawah ini jika Anda sudah mengunggah foto ke folder assets/img/layanan/
$img_hero = "assets/img/layanan/hero.jpg";
$img_01   = "assets/img/layanan/hama.jpg";
$img_02   = "assets/img/layanan/nutrisi.jpg";
$img_03   = "assets/img/layanan/edukasi.jpg";

// Fallback jika file tidak ada (menggunakan link internet sementara)
$f_hero = "https://images.unsplash.com/photo-1595841696677-6489ff3f8cd1?auto=format&fit=crop&w=600&q=80";
$f_01   = "https://images.unsplash.com/photo-1592840331052-16e15c2c6f95?auto=format&fit=crop&w=400&q=80";
$f_02   = "https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?auto=format&fit=crop&w=400&q=80";
$f_03   = "https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?auto=format&fit=crop&w=400&q=80";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Eksklusif | Aulia Tani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
        }
        .service-number {
            -webkit-text-stroke: 1px rgba(16, 185, 129, 0.2);
            color: transparent;
        }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-pattern text-slate-900 overflow-x-hidden">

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
                    <a href="layanan.php" class="text-emerald-600 relative after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Layanan</a>
                    <a href="informasi.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Informasi</a>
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
                    <a href="layanan.php" class="text-3xl font-black text-emerald-600">Layanan</a>
                    <a href="informasi.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Informasi</a>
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

    <!-- UNIQUE SPLIT HERO SECTION -->
    <header class="pt-40 pb-24 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row items-center gap-16 md:gap-24">
            <!-- Left: Text Content -->
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-black uppercase tracking-widest mb-8">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-ping"></span>
                    Professional Agriculture Support
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-[1.1] mb-8 tracking-tighter">
                    Pendampingan Ahli <br>Untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Keberhasilan Panen.</span>
                </h1>
                <p class="text-base md:text-lg text-slate-500 max-w-xl leading-relaxed mb-10 font-medium">
                    Kami tidak hanya menjual produk, kami hadir di lapangan untuk memastikan setiap kendala pertanian Anda mendapatkan solusi teknis yang tepat dan akurat.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                    <a href="#explore" class="px-8 py-4 bg-slate-900 text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-xl shadow-slate-200">
                        Lihat Layanan Kami
                    </a>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest px-4">Atau</span>
                    <a href="https://wa.me/6285320476116" target="_blank" class="flex items-center gap-2 text-emerald-600 font-black text-xs uppercase tracking-widest hover:gap-4 transition-all">
                        Chat Konsultasi <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Small Framed Image -->
            <div class="flex-1 relative group">
                <div class="absolute -inset-4 bg-emerald-500/10 rounded-[3rem] blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="relative bg-white p-4 rounded-[3rem] shadow-2xl border border-slate-100 rotate-2 group-hover:rotate-0 transition-transform duration-700 overflow-hidden">
                    <img src="<?= file_exists($img_hero) ? $img_hero : $f_hero ?>" 
                         class="w-full h-[400px] object-cover rounded-[2rem]" alt="Layanan Tani">
                    <div class="absolute bottom-10 left-10 right-10 bg-white/90 backdrop-blur-md p-6 rounded-2xl border border-white shadow-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-emerald-600 rounded-xl flex items-center justify-center text-white text-xl">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Field Expert</p>
                                <p class="text-sm font-black text-slate-800 tracking-tight">Kunjungan Lapangan Rutin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- SERVICES LIST -->
    <section class="max-w-7xl mx-auto px-6 md:px-12 py-32" id="explore">
        <div class="space-y-32">
            
            <!-- Service 1: Konsultasi Hama Lapangan -->
            <div id="hama" class="flex flex-col lg:flex-row items-center gap-16 lg:gap-32">
                <div class="w-full lg:w-1/2 relative">
                    <div class="service-number text-8xl md:text-[12rem] font-black absolute -top-20 -left-10 z-0">01</div>
                    <div class="relative z-10 bg-white p-8 rounded-[3.5rem] shadow-xl border border-slate-50">
                        <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-3xl flex items-center justify-center text-3xl mb-8">
                            <i class="fas fa-bug"></i>
                        </div>
                        <h3 class="text-3xl md:text-4xl font-black text-slate-900 mb-6">Konsultasi Hama Lapangan</h3>
                        <p class="text-slate-500 text-lg leading-relaxed mb-8">Tim kami akan datang langsung ke lokasi lahan Anda untuk melakukan identifikasi serangan hama secara mendalam dan memberikan resep penanganan yang efektif.</p>
                        <ul class="space-y-4 mb-10">
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-rose-500"></i> Identifikasi Jenis Hama & Penyakit</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-rose-500"></i> Rekomendasi Dosis & Jenis Obat</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-rose-500"></i> Evaluasi Hasil Pasca Penyemprotan</li>
                        </ul>
                        <a href="https://wa.me/6285320476116?text=Halo%20Admin,%20saya%20ingin%20jadwal%20Kunjungan%20Hama%20Lapangan." target="_blank" class="inline-block px-10 py-4 bg-rose-600 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-rose-100 hover:bg-rose-700 transition-all">Jadwalkan Kunjungan</a>
                    </div>
                </div>
                <div class="hidden lg:block w-1/3">
                    <img src="<?= file_exists($img_01) ? $img_01 : $f_01 ?>" class="w-full rounded-[2.5rem] shadow-2xl grayscale hover:grayscale-0 transition-all duration-700" alt="">
                </div>
            </div>

            <!-- Service 2: Analisis Nutrisi Tepat -->
            <div id="nutrisi" class="flex flex-col lg:flex-row-reverse items-center gap-16 lg:gap-32">
                <div class="w-full lg:w-1/2 relative">
                    <div class="service-number text-8xl md:text-[12rem] font-black absolute -top-20 -right-10 z-0">02</div>
                    <div class="relative z-10 bg-white p-8 rounded-[3.5rem] shadow-xl border border-slate-50">
                        <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-3xl flex items-center justify-center text-3xl mb-8">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h3 class="text-3xl md:text-4xl font-black text-slate-900 mb-6">Analisis Nutrisi Tepat</h3>
                        <p class="text-slate-500 text-lg leading-relaxed mb-8">Pastikan tanaman Anda mendapatkan nutrisi yang tepat. Kami membantu menyusun rencana pemupukan yang efisien berdasarkan fase pertumbuhan tanaman.</p>
                        <ul class="space-y-4 mb-10">
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-emerald-500"></i> Rekomendasi Kombinasi Pupuk</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-emerald-500"></i> Pengaturan Jadwal Nutrisi Berkala</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-emerald-500"></i> Tips Optimalisasi Hasil Buah/Bulir</li>
                        </ul>
                        <a href="https://wa.me/6285320476116?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20mengenai%20Nutrisi%20Tanaman." target="_blank" class="inline-block px-10 py-4 bg-emerald-600 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition-all">Konsultasi Nutrisi</a>
                    </div>
                </div>
                <div class="hidden lg:block w-1/3">
                    <img src="<?= file_exists($img_02) ? $img_02 : $f_02 ?>" class="w-full rounded-[2.5rem] shadow-2xl grayscale hover:grayscale-0 transition-all duration-700" alt="">
                </div>
            </div>

            <!-- Service 3: Edukasi Teknik Tani Modern -->
            <div id="edukasi" class="flex flex-col lg:flex-row items-center gap-16 lg:gap-32">
                <div class="w-full lg:w-1/2 relative">
                    <div class="service-number text-8xl md:text-[12rem] font-black absolute -top-20 -left-10 z-0">03</div>
                    <div class="relative z-10 bg-white p-8 rounded-[3.5rem] shadow-xl border border-slate-50">
                        <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-3xl flex items-center justify-center text-3xl mb-8">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="text-3xl md:text-4xl font-black text-slate-900 mb-6">Edukasi Teknik Tani Modern</h3>
                        <p class="text-slate-500 text-lg leading-relaxed mb-8">Kami mengadakan sesi edukasi berkala mengenai cara penggunaan alat pertanian modern dan teknik bercocok tanam terbaru untuk hasil yang lebih maksimal.</p>
                        <ul class="space-y-4 mb-10">
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-amber-500"></i> Demo Alat Pertanian Terbaru</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-amber-500"></i> Workshop Penanganan Hama Terpadu</li>
                            <li class="flex items-center gap-3 text-sm font-bold text-slate-600"><i class="fas fa-check text-amber-500"></i> Update Teknologi Benih Unggul</li>
                        </ul>
                        <a href="informasi.php" class="inline-block px-10 py-4 bg-amber-500 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-amber-100 hover:bg-amber-600 transition-all">Lihat Jadwal Edukasi</a>
                    </div>
                </div>
                <div class="hidden lg:block w-1/3">
                    <img src="<?= file_exists($img_03) ? $img_03 : $f_03 ?>" class="w-full rounded-[2.5rem] shadow-2xl grayscale hover:grayscale-0 transition-all duration-700" alt="">
                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 pt-24 pb-12 text-slate-400 px-6 md:px-12">
        <div class="max-w-7xl mx-auto text-center md:text-left">
            <div class="flex flex-col md:flex-row justify-between items-center border-t border-slate-800 pt-12 gap-8">
                <div class="flex items-center gap-3">
                    <div class="bg-emerald-600 p-2 rounded-xl text-white">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <span class="text-2xl font-black text-white tracking-tighter">Aulia<span class="text-amber-500">Tani</span></span>
                </div>
                <p class="text-xs font-medium uppercase tracking-[0.3em]">&copy; 2026 Aulia Tani. Sahabat Setia Petani Anda.</p>
                <div class="flex gap-6">
                    <a href="login.php" class="text-slate-700 hover:text-emerald-500 transition-all text-xs font-black uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-lock"></i> Staff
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
