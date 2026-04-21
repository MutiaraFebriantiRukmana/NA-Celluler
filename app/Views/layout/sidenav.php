<div class="sidebar flex flex-col h-full justify-between">
    <div>
       <!-- Header Logo -->
            <div class="p-6 border-b border-gray-300 flex items-center gap-4">
                <div class="w-14 h-14 flex-shrink-0 rounded-full bg-white border-2 border-green-400 shadow-sm flex items-center justify-center overflow-hidden">
                    <img src="/img/logoo.png" alt="NA Celluler" class="w-full h-full object-contain p-1">
                </div>

                <div class="flex flex-col">
                    <h1 class="text-xl font-extrabold text-gray-800 leading-tight">NA Celluler</h1>
                    
                    <?php 
                        $userRole = session()->get('role'); 

                        $tampilanRole = !empty($userRole) ? ucfirst($userRole) : 'Admin';
                    ?>

                    <span class="text-sm font-bold text-green-500">
                        <?= $tampilanRole; ?>
                    </span>
                </div>

            </div>

        <!-- Menu Navigasi -->
        <nav class="p-4 space-y-2">
            
            <?php 
                $uri = service('uri'); 
                // Menggunakan setSilent() agar tidak error jika dibuka di root url '/'
                $uri->setSilent(); 
                $segment = $uri->getSegment(1); 
            ?>
            
            <!-- Dashboard -->
            <a href="/dashboard" 
               class="sidebar-menu-item p-3 flex items-center space-x-3 text-gray-700 hover:bg-green-300 transition duration-150 rounded-lg <?= ($segment == 'dashboard') ? 'active' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <span class="font-medium">Dashboard</span>
            </a>

            <!-- Stok Barang -->
            <a href="/barang" 
               class="sidebar-menu-item p-3 flex items-center space-x-3 text-gray-700 hover:bg-green-300 transition duration-150 rounded-lg <?= ($segment == 'barang') ? 'active' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m4 4v10m0 0v-4m8 4v-4m-8 4v4m8-4v4"></path></svg>
                <span class="font-medium">Stok Barang</span>
            </a>

            <!-- Laporan Harian -->
            <a href="/laporan" 
               class="sidebar-menu-item p-3 flex items-center space-x-3 text-gray-700 hover:bg-green-300 transition duration-150 rounded-lg <?= ($segment == 'laporan') ? 'active' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4m0 0l3-3m-3 3l-3-3m-3 3h6m0 0h6m0-6h6m-3-3h3m0 0v-3m0 3v3"></path></svg>
                <span class="font-medium">Laporan Harian</span>
            </a>

            <!-- Grafik Penjualan -->
            <a href="/grafik-penjualan" 
               class="sidebar-menu-item p-3 flex items-center space-x-3 text-gray-700 hover:bg-green-300 transition duration-150 rounded-lg <?= ($segment == 'grafik-penjualan') ? 'active' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                <span class="font-medium">Grafik Penjualan</span>
            </a>

        </nav>
    </div>
    
    <!-- Logout Button -->
    <div class="p-6 border-t border-gray-300">
        <a href="/logout" class="flex items-center space-x-2 text-red-600 font-semibold hover:text-red-800 transition duration-150">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span>Logout</span>
        </a>
    </div>
</div>