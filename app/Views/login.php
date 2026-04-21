<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NA Celluler</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Konfigurasi Font yang sama dengan Dashboard -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6; 
        }
        .btn-primary {
            background-color: #10b981; 
            transition: background-color 0.2s;
        }
        .btn-primary:hover {
            background-color: #059669; 
        }
        .header-bg {
            background-color: #e0f2f1; 
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="header-bg p-8 text-center border-b border-gray-200 flex flex-col items-center">
            
            <!-- LOGO  -->
            <div class="h-24 w-24 bg-white rounded-full flex items-center justify-center shadow-md mb-4 border-4 border-white ring-1 ring-gray-100">
                <img src="/img/logoo.png" alt="Logo NA Celluler" class="h-16 w-auto object-contain">
            </div>
            
            <h1 class="text-3xl font-extrabold text-gray-800">NA Celluler</h1>
            <p class="text-gray-600 text-sm mt-2 font-medium">Sistem Pelaporan</p>
        </div>

        <!-- Form Area -->
        <div class="p-8">
            
            <!-- Menampilkan Pesan Error -->
            <?php if(session()->getFlashdata('msg')):?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-sm rounded" role="alert">
                    <p class="font-bold">Gagal Login</p>
                    <p><?= session()->getFlashdata('msg') ?></p>
                </div>
            <?php endif;?>

            <form action="<?= base_url('/login/process') ?>" method="post" class="space-y-6">
                
                <!-- Input Username -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                    <div class="relative">
                        <!-- Icon User -->
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" required 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none transition duration-200 placeholder-gray-400 text-gray-700"
                            placeholder="Masukkan username anda">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <!-- Icon Lock -->
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none transition duration-200 placeholder-gray-400 text-gray-700"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Tombol Login -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white btn-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        MASUK
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Card -->
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">
                &copy; <?= date('Y') ?> NA Celluler. Mutiara Febrianti Rukmana
            </p>
        </div>
    </div>

</body>
</html>