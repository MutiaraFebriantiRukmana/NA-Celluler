<!-- NAVBAR / HEADER ATAS -->
<div class="bg-white shadow-sm border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-20">
    
    <!-- Judul Halaman -->
    <div>
        <h2 class="text-xl font-bold text-gray-800"><?= $title ?? 'Dashboard'; ?></h2>
        <p class="text-xs text-gray-500 mt-0.5">Sistem Informasi Inventori & Penjualan</p>
    </div>

    <!-- Profil User & Avatar -->
    <div class="flex items-center space-x-4">
        
        <!-- teks nama sama rol nya muncul kalau layar mentok atas -->
        <div class="text-right hidden md:block">
            <p class="text-sm font-bold text-gray-700 leading-tight">
                <?= session()->get('name') ?? 'User'; ?>
            </p>
            <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full uppercase font-bold tracking-wider">
                <?= session()->get('role') ?? 'Guest'; ?>
            </span>
        </div>

        <!-- avatar berdasarkan role -> buat profile -->
        <?php 
            $role = strtolower(session()->get('role') ?? 'admin');
            
            if ($role == 'owner') {
                $avatarUrl = "https://api.dicebear.com/7.x/avataaars/svg?seed=Jack&backgroundColor=c0aede";
            } else {
                $avatarUrl = "https://api.dicebear.com/7.x/avataaars/svg?seed=Coco&backgroundColor=b6e3f4";
            }
        ?>

        <!-- bingkai profile -->
        <div class="relative group">
            <div class="h-11 w-11 rounded-full border-2 border-gray-100 p-0.5 bg-white shadow-sm overflow-hidden cursor-pointer transition-transform hover:scale-105">
                <img src="<?= $avatarUrl; ?>" alt="Profil" class="h-full w-full object-cover">
            </div>
            
            <!-- nambahin titik hijau online-->
            <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-2 ring-white"></span>
        </div>

    </div>
</div>