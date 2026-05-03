<?php
session_start();
include 'config/koneksi.php';

// Aksi: Hapus Item
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id_hapus]);
    header("Location: keranjang.php");
    exit();
}

// Aksi: Update Qty
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $q) {
        if ($q <= 0) unset($_SESSION['keranjang'][$id]);
        else $_SESSION['keranjang'][$id] = $q;
    }
    header("Location: keranjang.php");
    exit();
}

$items = [];
$grand_total = 0;

if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $id => $qty) {
        $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
        $p = mysqli_fetch_assoc($q);
        if ($p) {
            $p['qty'] = $qty;
            $p['subtotal'] = $p['harga'] * $qty;
            $grand_total += $p['subtotal'];
            $items[] = $p;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Aulia Tani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-pattern text-slate-900">

    <!-- NAVIGATION -->
    <nav class="fixed top-0 left-0 right-0 z-[100] glass-nav border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-5 flex items-center justify-between">
            <a href="belanja.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                    <i class="fas fa-arrow-left"></i>
                </div>
                <span class="text-xs font-black uppercase tracking-widest text-slate-400 group-hover:text-emerald-600">Kembali Belanja</span>
            </a>
            <div class="flex items-center gap-3">
                <div class="bg-emerald-600 p-2 rounded-xl text-white">
                    <i class="fas fa-leaf"></i>
                </div>
                <span class="text-xl font-extrabold text-emerald-900 tracking-tighter">Aulia<span class="text-amber-500">Tani</span></span>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-24 px-6 md:px-12 max-w-7xl mx-auto">
        <h1 class="text-4xl font-black text-slate-900 mb-12 tracking-tight italic">Keranjang <span class="text-emerald-600">Anda.</span></h1>

        <?php if (empty($items)): ?>
            <div class="bg-white rounded-[3rem] p-20 text-center border border-slate-100 shadow-sm">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-4xl text-slate-200 mx-auto mb-8">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-800 mb-4">Keranjang Kosong</h2>
                <p class="text-slate-400 mb-10 max-w-xs mx-auto">Anda belum menambahkan produk apa pun ke keranjang belanja.</p>
                <a href="belanja.php" class="inline-block px-10 py-4 bg-emerald-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-emerald-100 hover:bg-emerald-700 transition-all">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="flex flex-col xl:flex-row gap-12">
                <!-- Cart Items -->
                <div class="flex-1">
                    <form action="keranjang.php" method="POST" id="cartForm">
                        <input type="hidden" name="update_qty" value="1">
                        <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] border-b border-slate-100">
                                        <th class="p-8">Produk</th>
                                        <th class="p-8 text-center">Harga</th>
                                        <th class="p-8 text-center">Jumlah</th>
                                        <th class="p-8 text-right">Subtotal</th>
                                        <th class="p-8"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php foreach ($items as $item): ?>
                                    <tr class="group hover:bg-slate-50/50 transition">
                                        <td class="p-8">
                                            <div class="flex items-center gap-6">
                                                <img src="<?= !empty($item['foto']) ? 'assets/img/produk/'.$item['foto'] : 'https://images.unsplash.com/photo-1592840331052-16e15c2c6f95?auto=format&fit=crop&w=100&q=80' ?>" 
                                                     class="w-16 h-16 object-cover rounded-2xl" alt="">
                                                <div>
                                                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-600 transition"><?= $item['nama_produk'] ?></h4>
                                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest"><?= $item['kategori'] ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-8 text-center font-bold text-slate-500 text-sm">
                                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                        </td>
                                        <td class="p-8">
                                            <div class="flex items-center justify-center">
                                                <input type="number" name="qty[<?= $item['id_produk'] ?>]" value="<?= $item['qty'] ?>" min="1" 
                                                       onchange="document.getElementById('cartForm').submit()"
                                                       class="w-16 py-2 bg-slate-50 border-none rounded-xl text-center font-black text-slate-700 focus:ring-2 focus:ring-emerald-500 transition outline-none">
                                            </div>
                                        </td>
                                        <td class="p-8 text-right font-black text-slate-800">
                                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </td>
                                        <td class="p-8 text-right">
                                            <a href="keranjang.php?hapus=<?= $item['id_produk'] ?>" class="text-slate-300 hover:text-rose-500 transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>

                <!-- Summary & Checkout Form -->
                <div class="xl:w-96">
                    <div class="bg-slate-900 rounded-[3rem] p-10 text-white shadow-2xl shadow-emerald-900/20 sticky top-32">
                        <h3 class="text-xl font-black mb-8 italic tracking-tight">Ringkasan Pesanan</h3>
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-slate-400 text-sm font-medium">
                                <span>Total Barang</span>
                                <span class="text-white font-bold"><?= array_sum($_SESSION['keranjang']) ?> Unit</span>
                            </div>
                            <div class="h-[1px] bg-white/10"></div>
                            <div class="flex justify-between items-end">
                                <span class="text-xs font-black uppercase tracking-widest text-emerald-400">Total Bayar</span>
                                <span class="text-2xl font-black">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <form action="proses_checkout.php" method="POST" class="space-y-6">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500">Nama Lengkap</label>
                                <input type="text" name="nama" required placeholder="Contoh: Pak Tani Jaya"
                                       class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 px-5 text-sm font-bold focus:bg-white/10 focus:border-emerald-500 outline-none transition">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500">Alamat Lengkap</label>
                                <textarea name="alamat" required placeholder="Nama Desa, Kecamatan, No. HP" rows="3"
                                          class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 px-5 text-sm font-bold focus:bg-white/10 focus:border-emerald-500 outline-none transition"></textarea>
                            </div>
                            
                            <button type="submit" class="w-full py-5 bg-emerald-600 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] hover:bg-emerald-500 shadow-xl shadow-emerald-900/50 transition-all active:scale-95 flex items-center justify-center gap-3">
                                Konfirmasi Pesanan <i class="fas fa-check-double"></i>
                            </button>
                        </form>

                        <p class="mt-8 text-[10px] text-slate-500 text-center font-medium leading-relaxed">
                            Pesanan akan langsung memotong stok dan data tercatat otomatis ke sistem analitik kami.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
