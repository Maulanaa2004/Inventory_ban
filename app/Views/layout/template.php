<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Ban - Management System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --sidebar-bg: #1a2332;
            --sidebar-text: #e0e0e0;
            --active-nav: #0d6efd;
            --navbar-height: 90px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
            min-height: var(--navbar-height);
            display: flex;
            align-items: center;
        }

        .navbar-custom .brand-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .navbar-custom .navbar-text {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }

        .main-container {
            display: flex;
            flex: 1;
        }

        .sidebar {
            background: linear-gradient(180deg, #1a2332 0%, #242d3d 100%);
            width: 260px;
            padding: 2rem 1rem;
            color: var(--sidebar-text);
            position: fixed;
            left: 0;
            top: var(--navbar-height);
            height: calc(100vh - var(--navbar-height));
            overflow-y: auto;
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
        }

        .content-wrapper {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
            width: calc(100% - 260px);
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.5);
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .nav-link {
            color: var(--sidebar-text);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }

        .footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 2rem;
            text-align: center;
            color: #495057;
            margin-left: 260px;
        }
    </style>
</head>
<body>
    <nav class="navbar-custom">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <div class="brand-text">
                    <i class="bi bi-tools" style="font-size: 2rem; color: #FFD700;"></i> 
                    Inventory Ban
                </div>
                <div class="navbar-text">Tire Maintenance System</div>
            </div>
            <div class="navbar-text">
                <i class="bi bi-person-circle"></i> Admin
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="sidebar">
            <small class="sidebar-section-title">Master Data</small>
            <nav class="nav-menu">
                <a class="nav-link <?= uri_string() == 'jenisban' ? 'active' : '' ?>" href="<?= site_url('jenisban') ?>">
                    <i class="bi bi-box"></i> Jenis Ban
                </a>
                <a class="nav-link <?= uri_string() == 'merkban' ? 'active' : '' ?>" href="<?= site_url('merkban') ?>">
                    <i class="bi bi-tags"></i> Merk Ban
                </a>
                <a class="nav-link <?= uri_string() == 'ukuranban' ? 'active' : '' ?>" href="<?= site_url('ukuranban') ?>">
                    <i class="bi bi-rulers"></i> Ukuran Ban
                </a>
                <a class="nav-link <?= uri_string() == 'driver' ? 'active' : '' ?>" href="<?= site_url('driver') ?>">
                    <i class="bi bi-person"></i> Driver
                </a>
                <a class="nav-link <?= uri_string() == 'armada' ? 'active' : '' ?>" href="<?= site_url('armada') ?>">
                    <i class="bi bi-truck"></i> Armada
                </a>
            </nav>

            <small class="sidebar-section-title">Transaksi</small>
            <nav class="nav-menu">
                <a class="nav-link <?= uri_string() == 'banmasuk' ? 'active' : '' ?>" href="<?= site_url('banmasuk') ?>">
                    <i class="bi bi-box-arrow-in-down"></i> Ban Masuk
                </a>
                <a class="nav-link <?= uri_string() == 'bankeluar' ? 'active' : '' ?>" href="<?= site_url('bankeluar') ?>">
                    <i class="bi bi-box-arrow-up"></i> Ban Keluar
                </a>
            </nav>
        </div>

        <div class="content-wrapper">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <div class="footer">
        <p class="mb-0">
            <small>&copy; 2026 Inventory Ban Management System. Buhe Ganteng.</small>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>