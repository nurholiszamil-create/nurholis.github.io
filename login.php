<?php
session_start();
if(isset($_SESSION['login'])) {
    header("location: admin/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Aulia Tani Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .bg-animate {
            background: linear-gradient(-45deg, #064e3b, #065f46, #047857, #059669);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center p-4 overflow-hidden">
    
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="w-full h-full object-cover scale-110 blur-[2px]" alt="Sawah">
        <div class="absolute inset-0 bg-emerald-950/70 mix-blend-multiply"></div>
    </div>

    <div class="z-10 w-full max-w-md">
        <!-- Card Container -->
        <div class="glass p-10 rounded-[3.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/30 animate-fade-in">
            
            <div class="text-center mb-10">
                <div class="inline-flex p-4 bg-emerald-600 text-white rounded-3xl shadow-xl shadow-emerald-500/30 mb-6">
                    <i class="fas fa-leaf text-2xl"></i>
                </div>
                <h1 class="text-4xl font-black text-emerald-900 tracking-tight">Aulia Tani</h1>
                <p class="text-emerald-700/60 font-bold mt-1 uppercase text-[10px] tracking-[0.2em]">Dashboard Access</p>
            </div>

            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] == "gagal"): ?>
                    <div class="bg-red-50/80 backdrop-blur-sm border-l-4 border-red-500 p-4 mb-8 rounded-2xl animate-shake">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                            <div>
                                <p class="text-xs font-black text-red-800">LOGIN GAGAL</p>
                                <p class="text-[10px] text-red-600 font-medium">Username atau password tidak cocok.</p>
                            </div>
                        </div>
                    </div>
                <?php elseif($_GET['pesan'] == "berhasil_daftar"): ?>
                    <div class="bg-emerald-50/80 backdrop-blur-sm border-l-4 border-emerald-500 p-4 mb-8 rounded-2xl">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                            <div>
                                <p class="text-xs font-black text-emerald-800">PENDAFTARAN BERHASIL</p>
                                <p class="text-[10px] text-emerald-600 font-medium">Akun siap digunakan. Silakan masuk.</p>
                            </div>
                        </div>
                    </div>
                <?php elseif($_GET['pesan'] == "logout"): ?>
                    <div class="bg-blue-50/80 backdrop-blur-sm border-l-4 border-blue-500 p-5 mb-8 rounded-3xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-500 mr-4">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-blue-800">LOGOUT BERHASIL</p>
                                <p class="text-[10px] text-blue-600 font-medium">Sesi telah berakhir dengan aman.</p>
                            </div>
                        </div>
                        <a href="index.php" class="px-4 py-2 bg-white text-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-blue-50 transition shadow-sm border border-blue-100">
                            Beranda
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <form action="proses_login.php" method="POST" class="space-y-6" autocomplete="off">
                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Username</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="text" name="username" required readonly
                               onfocus="this.removeAttribute('readonly');" onblur="this.setAttribute('readonly', true);"
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="Masukkan username" autocomplete="off">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-emerald-800/50 uppercase tracking-[0.2em] ml-4 mb-2 group-focus-within:text-emerald-600 transition-colors">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-emerald-800/30 group-focus-within:text-emerald-600 transition-colors"></i>
                        <input type="password" name="password" required readonly
                               onfocus="this.removeAttribute('readonly');" onblur="this.setAttribute('readonly', true);"
                               class="w-full pl-12 pr-6 py-4 bg-white/50 rounded-2xl border-2 border-transparent focus:border-emerald-500/30 focus:bg-white outline-none transition-all duration-300 font-bold text-emerald-900 placeholder:text-emerald-800/20" 
                               placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-emerald-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl shadow-emerald-500/40 hover:bg-emerald-700 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    Masuk Sekarang <i class="fas fa-sign-in-alt ml-2"></i>
                </button>
            </form>
            
            <div class="mt-12 text-center">
                <p class="text-sm text-emerald-900/60 font-medium mb-6">Belum punya akses? 
                    <a href="register.php" class="text-emerald-700 font-black hover:text-emerald-500 transition border-b-2 border-emerald-700/20 hover:border-emerald-500 pb-1 ml-1">Daftar Akun</a>
                </p>
                
                <a href="index.php" class="inline-flex items-center gap-3 px-6 py-3 bg-white/40 hover:bg-white text-emerald-800 rounded-2xl font-black text-xs uppercase tracking-widest transition-all duration-300 shadow-sm border border-emerald-900/10 hover:-translate-y-1 group"> 
                    <i class="fas fa-home group-hover:scale-110 transition-transform"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>