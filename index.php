<?php 
session_start();
include 'config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulia Tani | Solusi Pertanian Digital Premium</title>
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
        .hero-gradient {
            background: linear-gradient(to right, rgba(6, 78, 59, 0.9), rgba(6, 78, 59, 0.2));
        }
    </style>
</head>
<body class="bg-white text-slate-900 overflow-x-hidden">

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
                    <a href="index.php" class="text-emerald-600 relative after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Home</a>
                    <a href="belanja.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Belanja</a>
                    <a href="layanan.php" class="hover:text-emerald-600 transition-all hover:tracking-[0.25em]">Layanan</a>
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
                    <a href="index.php" class="text-3xl font-black text-emerald-600">Home</a>
                    <a href="belanja.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Belanja</a>
                    <a href="layanan.php" class="text-3xl font-black text-slate-300 hover:text-emerald-600 transition">Layanan</a>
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

    <!-- HERO SECTION -->
    <section class="relative min-h-[90vh] flex items-center pt-20">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="Hero">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 w-full">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-1.5 bg-amber-500/20 text-amber-400 rounded-full text-xs font-black uppercase tracking-[0.2em] mb-6">
                    <i class="fas fa-star mr-2"></i> Solusi Petani Modern
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-[1.2] mb-8 tracking-tight">
                    Hasil Panen <span class="text-emerald-400">Maksimal</span> <br>Dimulai dari Sini.
                </h1>
                <p class="text-base md:text-lg text-emerald-50/70 font-medium mb-10 leading-relaxed tracking-wide">
                    Aulia Tani menyediakan sarana produksi pertanian berkualitas tinggi dengan dukungan teknologi digital untuk membantu kesuksesan setiap langkah Anda di lahan.
                </p>
                <div class="flex flex-wrap gap-5">
                    <a href="https://wa.me/6285320476116?text=Halo%20Aulia%20Tani,%20saya%20ingin%20tanya%20mengenai%20produk%20pertanian." target="_blank" class="px-8 py-4 bg-emerald-500 text-white rounded-2xl font-bold text-base shadow-2xl shadow-emerald-900/40 hover:bg-emerald-400 transition-all transform hover:-translate-y-1">
                        Hubungi Kami <i class="fab fa-whatsapp ml-2"></i>
                    </a>
                    <a href="belanja.php" class="px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-2xl font-bold text-base hover:bg-white/20 transition-all">
                        Katalog Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI UNGGULAN -->
    <section class="max-w-7xl mx-auto px-6 md:px-12 py-24">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Unggulan</h2>
                <p class="text-slate-400 mt-1 text-sm font-medium tracking-wide">Pilihan kategori terbaik untuk mendukung produktivitas lahan Anda.</p>
            </div>
            <a href="belanja.php" class="text-emerald-600 font-black text-sm hover:gap-3 transition-all flex items-center gap-2 group">
                Lihat Semua Produk <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
            <?php 
            $kategori = [
                ['icon' => 'fas fa-seedling', 'nama' => 'Benih Tanaman', 'slug' => 'Benih Tanaman', 'color' => 'from-emerald-500 to-teal-600'],
                ['icon' => 'fas fa-flask', 'nama' => 'Pupuk & Nutrisi', 'slug' => 'Pupuk & Nutrisi', 'color' => 'from-blue-500 to-indigo-600'],
                ['icon' => 'fas fa-tools', 'nama' => 'Alat Pertanian', 'slug' => 'Alat Pertanian', 'color' => 'from-amber-500 to-orange-600'],
                ['icon' => 'fas fa-bug', 'nama' => 'Pestisida Aman', 'slug' => 'Pestisida', 'color' => 'from-rose-500 to-red-600'],
                ['icon' => 'fas fa-leaf', 'nama' => 'Produk Organik', 'slug' => 'Produk Organik', 'color' => 'from-lime-500 to-green-600']
            ];
            foreach($kategori as $k):
            ?>
            <a href="belanja.php?kategori=<?= urlencode($k['slug']) ?>" class="group relative aspect-square rounded-[2.5rem] overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 bg-white border border-slate-100 flex flex-col items-center justify-center p-6 text-center">
                <div class="mb-6 w-16 h-16 bg-gradient-to-br <?= $k['color'] ?> rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform duration-500">
                    <i class="<?= $k['icon'] ?>"></i>
                </div>
                <h4 class="text-slate-800 font-extrabold text-sm leading-tight mb-2"><?= $k['nama'] ?></h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity duration-500">Lihat Koleksi</p>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r <?= $k['color'] ?> transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SMART SOLUTION ASSISTANT (DECISION SUPPORT) -->
    <section class="max-w-7xl mx-auto px-6 md:px-12 py-32 bg-slate-950 rounded-[3.5rem] relative overflow-hidden my-24 shadow-2xl">
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-blue-500/10 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="relative z-10 text-center lg:text-left flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-emerald-500/20 text-emerald-400 rounded-full text-[11px] font-black uppercase tracking-[0.3em] mb-6 border border-emerald-500/20">
                    <i class="fas fa-magic animate-pulse"></i> AI Powered Solution
                </span>
                <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-8 leading-tight">Butuh Rekomendasi <span class="text-emerald-500">Ahli?</span></h2>
                <p class="text-slate-400 font-medium text-lg leading-relaxed mb-10">Jangan bingung memilih. Beritahu kami kondisi lahan Anda, dan asisten cerdas kami akan menyusunkan solusi terbaik untuk Anda berdasarkan pola sukses ribuan petani lain.</p>
                
                <div class="flex items-center gap-6">
                    <div class="flex -space-x-3">
                        <img src="https://ui-avatars.com/api/?name=F&background=059669&color=fff" class="w-10 h-10 rounded-full border-2 border-slate-900" alt="">
                        <img src="https://ui-avatars.com/api/?name=P&background=d97706&color=fff" class="w-10 h-10 rounded-full border-2 border-slate-900" alt="">
                        <img src="https://ui-avatars.com/api/?name=A&background=2563eb&color=fff" class="w-10 h-10 rounded-full border-2 border-slate-900" alt="">
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Dipercaya 2,500+ Petani</p>
                </div>
            </div>

            <div class="lg:w-1/2 w-full bg-white/5 backdrop-blur-xl p-8 md:p-12 rounded-[3.5rem] border border-white/10 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-10 -left-10 w-32 h-32 bg-emerald-500/10 blur-3xl"></div>
                
                <div class="space-y-10 relative z-10">
                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-emerald-400 ml-1 flex items-center gap-2">
                            <span class="w-5 h-5 bg-emerald-500 text-slate-950 rounded-full flex items-center justify-center text-[10px]">1</span> Apa yang Anda Tanam?
                        </label>
                        <select id="crop-select" class="w-full p-6 bg-slate-900 border border-white/10 rounded-[1.5rem] text-white font-bold focus:outline-none focus:border-emerald-500 transition-all appearance-none cursor-pointer hover:bg-slate-800 shadow-xl">
                            <option value="Padi">🌾 Padi</option>
                            <option value="Jagung">🌽 Jagung</option>
                            <option value="Cabai">🌶️ Cabai</option>
                            <option value="Tomat">🍅 Tomat</option>
                            <option value="Bawang">🧅 Bawang</option>
                            <option value="Sayuran">🥬 Sayuran</option>
                        </select>
                    </div>

                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-emerald-400 ml-1 flex items-center gap-2">
                            <span class="w-5 h-5 bg-emerald-500 text-slate-950 rounded-full flex items-center justify-center text-[10px]">2</span> Apa Kendala Utama?
                        </label>
                        <select id="issue-select" class="w-full p-6 bg-slate-900 border border-white/10 rounded-[1.5rem] text-white font-bold focus:outline-none focus:border-emerald-500 transition-all appearance-none cursor-pointer hover:bg-slate-800 shadow-xl">
                            <option value="hama">🐛 Serangan Hama / Penyakit</option>
                            <option value="tumbuh">🌱 Pertumbuhan Kurang Cepat</option>
                            <option value="hasil">💰 Ingin Hasil Panen Lebih Berat</option>
                            <option value="awal">🚜 Persiapan Tanam Awal</option>
                        </select>
                    </div>

                    <button onclick="getSmartSolution()" class="w-full py-6 bg-emerald-600 hover:bg-emerald-500 text-white rounded-[1.5rem] font-black text-sm uppercase tracking-[0.2em] shadow-2xl shadow-emerald-900/40 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-4">
                        Dapatkan Solusi <i class="fas fa-magic"></i>
                    </button>
                    
                    <p class="text-[9px] text-center text-slate-500 font-bold uppercase tracking-widest">Analisis data dilakukan secara otomatis & real-time</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function getSmartSolution() {
            const crop = document.getElementById('crop-select').value;
            const issue = document.getElementById('issue-select').value;
            
            let kategori = '';
            if(issue === 'hama') kategori = 'Pestisida';
            else if(issue === 'tumbuh' || issue === 'hasil') kategori = 'Pupuk & Nutrisi';
            else if(issue === 'awal') kategori = 'Benih Tanaman';
            
            // Redirect dengan filter kategori dan tanaman yang presisi
            window.location.href = 'belanja.php?kategori=' + encodeURIComponent(kategori) + '&tanaman=' + encodeURIComponent(crop);
        }
    </script>
    <!-- CTA SECTION - BOXED -->
    <section class="max-w-7xl mx-auto px-6 md:px-12 pb-24">
        <div class="relative bg-emerald-900 rounded-[4rem] p-12 md:p-20 overflow-hidden text-center text-white shadow-2xl">
            <!-- Background Elements -->
            <div class="absolute top-0 right-0 w-full h-full pointer-events-none">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-800 rounded-full blur-[120px] opacity-30 animate-pulse"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-700 rounded-full blur-[120px] opacity-30 animate-pulse"></div>
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
            </div>

            <div class="relative z-10 max-w-4xl mx-auto">
                <span class="inline-block px-5 py-2 bg-emerald-500/20 text-emerald-400 rounded-full text-xs font-black uppercase tracking-[0.3em] mb-8 border border-emerald-500/20">
                    Siap Melayani Anda
                </span>
                <h2 class="text-4xl md:text-6xl font-black mb-8 tracking-tighter leading-tight">Mulai Transformasi Lahan <br><span class="text-amber-400">Anda Hari Ini.</span></h2>
                <p class="text-emerald-100/80 text-lg md:text-xl max-w-2xl mx-auto mb-12 font-medium leading-relaxed">Gabung bersama ribuan petani modern lainnya yang telah membuktikan kualitas sarana produksi dari Aulia Tani.</p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="https://wa.me/6285320476116?text=Halo%20Aulia%20Tani,%20saya%20ingin%20konsultasi%20mengenai%20pertanian." target="_blank" class="px-10 py-5 bg-amber-500 text-white rounded-2xl font-black text-base shadow-2xl shadow-amber-900/40 hover:bg-amber-400 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center gap-3">
                        <i class="fab fa-whatsapp text-2xl"></i> Konsultasi via WhatsApp
                    </a>
                    <a href="belanja.php" class="px-10 py-5 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-2xl font-black text-base hover:bg-white/20 transition-all transform hover:-translate-y-1">
                        Katalog Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-emerald-950 pt-24 pb-12 text-slate-400 px-6 md:px-12 border-t border-white/5">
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