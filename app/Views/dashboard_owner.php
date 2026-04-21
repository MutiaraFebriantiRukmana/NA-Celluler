<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="min-h-screen w-full bg-[#BAF3D8] p-8 font-sans"> 
    
    <!-- HEADER  -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Owner</h2>
        <p class="text-sm text-gray-600">Aktivitas Terbaru</p>
    </div>

    <!-- menu kotak kotak -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        
        <!-- Total Produk -->
        <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center h-32 border border-green-100">
            <h3 class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-2">Total Produk</h3>
            <span class="text-3xl font-extrabold text-gray-800"><?= number_format($card_total_produk, 0, ',', '.') ?></span>
        </div>

        <!-- Total Stok -->
        <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center h-32 border border-green-100">
            <h3 class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-2">Total Stok Unit</h3>
            <span class="text-3xl font-extrabold text-gray-800"><?= number_format($card_total_stok, 0, ',', '.') ?></span>
        </div>

        <!-- Penjualan Hari Ini -->
        <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center h-32 border border-green-100">
            <h3 class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-2">Penjualan Hari Ini</h3>
            <span class="text-3xl font-extrabold text-green-600">Rp <?= number_format($card_jual_harian, 0, ',', '.') ?></span>
        </div>

        <!-- Keuntungan Bulan Ini -->
        <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col items-center justify-center text-center h-32 border border-green-100">
            <h3 class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-2">Keuntungan Bulan Ini</h3>
            <span class="text-3xl font-extrabold text-green-600">Rp <?= number_format($card_untung_bulan, 0, ',', '.') ?></span>
        </div>

    </div>

    <!-- STOK MENIPIS & HABIS  -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            Perhatian: Stok Menipis / Habis
        </h3>
        
        <div class="space-y-3">
            <?php if(empty($stok_menipis)): ?>
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm font-medium text-center">
                    Stok aman!
                </div>
            <?php else: ?>
                <?php foreach($stok_menipis as $item): ?>
                    <?php 
                        // Logika Cek Stok
                        $stok = (int)$item['jumlah_stok'];
                        $isHabis = ($stok <= 0);
                        $bgClass = $isHabis ? 'bg-red-100 border-red-300' : 'bg-orange-50 border-orange-200';
                        $textClass = $isHabis ? 'text-red-800' : 'text-orange-800';
                    ?>

                    <div class="flex justify-between items-center <?= $bgClass ?> border rounded-lg px-4 py-3 shadow-sm">
                        <!-- Nama Barang -->
                        <span class="<?= $textClass ?> font-bold text-sm">
                            <?= esc($item['nama_barang']) ?>
                        </span>
                        
                        <!-- Status Stok -->
                        <?php if ($isHabis): ?>
                            <span class="px-3 py-1 bg-red-600 text-white text-xs font-bold rounded shadow animate-pulse">
                                STOK HABIS!
                            </span>
                        <?php else: ?>
                            <span class="text-red-600 font-bold text-sm">
                                Sisa: <?= $stok ?> unit
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- PENJUALAN TERBARU -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            Penjualan Terbaru
        </h3>
        
        <div class="space-y-3">
            <?php if(empty($penjualan_terbaru)): ?>
                <p class="text-gray-500 text-sm italic text-center py-4">Belum ada transaksi penjualan hari ini.</p>
            <?php else: ?>
                <?php foreach($penjualan_terbaru as $jual): ?>
                <div class="flex justify-between items-center bg-green-50 border border-green-100 rounded-lg px-4 py-3 hover:bg-green-100 transition duration-150">
                    <!-- Info Barang -->
                    <div class="flex flex-col">
                        <span class="text-green-800 font-bold text-sm">
                            <?= esc($jual['nama_barang'] ?? 'Item Terhapus') ?>
                        </span>
                        <span class="text-green-600 text-xs">
                            <?= date('d M Y', strtotime($jual['tanggal_laporan'])) ?>
                        </span>
                    </div>
                    
                    <!-- Harga & Unit -->
                    <div class="text-right">
                        <span class="text-green-900 font-bold text-sm block">
                            Rp <?= number_format($jual['total_penjualan'], 0, ',', '.') ?>
                        </span>
                        <span class="text-green-700 text-xs font-semibold bg-green-200 px-2 py-0.5 rounded-full">
                            <?= $jual['jumlah_terjual'] ?> unit
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Space Bawah -->
    <div class="h-12"></div>

</div>

<?= $this->endSection() ?>