<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-dark: #213244;
            --primary-blue: #2a4d87;
            --accent-blue: #6b8bb9;
            --light-bg: #f8fafc;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Inter', sans-serif;
            color: var(--primary-dark);
        }

       
        .navbar {
            background-color: var(--primary-dark) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .welcome-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
        }

        .accent-bar {
            height: 5px;
            display: flex;
        }
        .bar { flex: 1; }

        .btn-action {
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s;
            border: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 600;
        }

        .btn-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .btn-koleksi { background-color: var(--primary-blue); color: white; }
        .btn-peminjaman { background-color: var(--accent-blue); color: white; }
        
        .user-badge {
            background: rgba(255,255,255,0.1);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-book-reader me-2"></i> PUSTAKA DIGITAL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="koleksi_buku.php">Koleksi Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="user-badge text-white me-3">
                        <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="proses/logout.php" class="btn btn-sm btn-outline-light rounded-pill">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="welcome-card card">
                    <!-- Accent stripes matching your theme -->
                    <div class="accent-bar">
                        <div class="bar" style="background: #2a4d87;"></div>
                        <div class="bar" style="background: #213244;"></div>
                        <div class="bar" style="background: #6b8bb9;"></div>
                        <div class="bar" style="background: #a3c9f1;"></div>
                    </div>
                    
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-thin fa-circle-check text-success" style="font-size: 60px; opacity: 0.8;"></i>
                        </div>
                        <h2 class="fw-bold">Halo, <?php echo $_SESSION['username']; ?>!</h2>
                        <p class="text-secondary">Selamat datang di panel kendali Pustaka Digital. Pilih menu di bawah untuk memulai.</p>
                        
                        <div class="row g-4 mt-4 px-md-5">
                            <div class="col-md-6">
                                <a href="koleksi_buku.php" class="btn btn-action btn-koleksi w-100">
                                    <i class="fas fa-layer-group fa-2x"></i>
                                    <span>Kelola Koleksi Buku</span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="peminjaman.php" class="btn btn-action btn-peminjaman w-100">
                                    <i class="fas fa-clipboard-list fa-2x"></i>
                                    <span>Kelola Peminjaman</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <p class="text-center mt-4 text-muted small">
                    &copy; 2026 Pustaka Digital System • Terhubung sebagai <strong><?php echo $_SESSION['username']; ?></strong>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>