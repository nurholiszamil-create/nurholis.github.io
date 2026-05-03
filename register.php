<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin | Aulia Tani Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center p-4 overflow-x-hidden">
    
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="w-full h-full object-cover scale-110 blur-[1px]" alt="Pertanian">
        <div class="absolute inset-0 bg-emerald-950/70 mix-blend-multiply"></div>
    </div>

    <div class="z-10 w-full max-w-md my-10">
        <!-- Card Container -->
        <div class="glass p-10 rounded-[3.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/30">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-emerald-900 tracking-tight">Buat Akun</h1>
                <p class="text-emerald-700/60 font-bold mt-1 uppercase text-[10px] tracking-[0.2em]">Sistem Administrasi Aulia Tani</p>
            </div>

            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] == "gagal"): ?>
                    <div class="bg-red-50/80 backdrop-blur-sm border-l-4 border-red-500 p-4 mb-6 rounded-2xl">
                        <p class="text-xs font-black text-red-800">PENDAFTARAN GAGAL</p>
                        <p class="text-[10px] text-red-600 font-medium">Terjadi kesalahan teknis.</p>
                    </div>
                <?php elseif($_GET['pesan'] == "username_ada"): ?>
                    <div class="bg-amber-50/80 backdrop-blur-sm border-l-4 border-amber-500 p-4 mb-6 rounded-2xl">
                        <p class="text-xs font-black text-amber-800">USERNAME TERPAKAI</p>
                        <p class="text-[10px] text-amber-600 font-medium">Silakan gunakan username yang lain.</p>
                    </div>
                <?php elseif($_GET['pesan'] == "password_tidak_sama"): ?>
                    <div class="bg-amber-50/80 backdrop-blur-sm border-l-4 border-amber-500 p-4 mb-6 rounded-2xl">
                        <p class="text-xs font-black text-amber-800">PASSWORD BERBEDA</p>
                        <p class="text-[10px] text-amber-600 font-medium">Konfirmasi password tidak cocok.</p>
                    </div>
                <?php elseif($_GET['pesan'] == "kode_salah"): ?>
                    <div class="bg-red-50/80 backdrop-blur-sm border-l-4 border-red-500 p-4 mb-6 rounded-2xl">
                        <p class="text-xs font-black text-red-800">KODE KEAMANAN SALAH</p>
                        <p class="text-[10px] text-red-600 font-medium">Anda tidak memiliki izin mendaftar.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <form action="proses_register.php" method="POST" class="space-y-5">
                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Nama Lengkap</label>
                    <div class="relative">
                        <i class="fas fa-id-card absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="text" name="nama" required 
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="Nama lengkap Anda">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Username</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="text" name="username" required 
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="Username admin">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="password" name="password" required 
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Konfirmasi Password</label>
                    <div class="relative">
                        <i class="fas fa-shield-alt absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="password" name="konfirmasi_password" required 
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Kode Keamanan Pendaftaran</label>
                    <div class="relative">
                        <i class="fas fa-key absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="text" name="kode_keamanan" required 
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="Masukkan kode rahasia">
                    </div>
                    <p class="text-[9px] text-emerald-900/40 mt-2 ml-4 font-bold uppercase tracking-wider">* Dapatkan kode ini dari pemilik toko.</p>
                </div>

                <button type="submit" class="w-full py-5 bg-emerald-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl shadow-emerald-500/40 hover:bg-emerald-700 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    Daftar Sekarang <i class="fas fa-user-plus ml-2"></i>
                </button>
            </form>
            
            <div class="mt-12 text-center space-y-6">
                <p class="text-sm text-emerald-900/60 font-medium">Sudah memiliki akun? 
                    <a href="login.php" class="text-emerald-700 font-black hover:text-emerald-500 transition border-b-2 border-emerald-700/20 hover:border-emerald-500 pb-1 ml-1">Masuk Kembali</a>
                </p>
                <a href="index.php" class="inline-flex items-center text-[10px] font-black text-emerald-900/40 uppercase tracking-widest hover:text-emerald-600 transition"> 
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>
