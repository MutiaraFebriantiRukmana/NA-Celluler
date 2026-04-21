<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'NA Celluler | Dashboard'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
        .sidebar {
            width: 280px;
            height: 100vh;
            background-color: #e0f2f1;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .content-area {
            margin-left: 280px;
            width: calc(100% - 280px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
            padding: 2.5rem;
        }
        .sidebar-menu-item.active {
            background-color: #10b981;
            color: white;
            font-weight: 600;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body>

    <div class="flex">
        
        <!-- Load Sidebar -->
        <?= $this->include('layout/sidenav'); ?>

        <!-- Area Konten dikanan -->
        <div class="content-area">
            
            <!-- Load Navbar (Top Bar) -->
            <?= $this->include('layout/navbar'); ?>

            <!-- Render Konten Halaman -->
            <div class="main-content">
                <?= $this->renderSection('content'); ?>
            </div>

            <!-- Load Footer -->
            <?= $this->include('layout/footer'); ?>
            
        </div>

    </div>

    <!-- Render Scripts Khusus per Halaman -->
    <?= $this->renderSection('scripts'); ?>

</body>
</html>