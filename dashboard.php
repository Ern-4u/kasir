<?php
session_start();

// Pastikan sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        /* === NAVBAR === */
        .navbar {
            background: linear-gradient(90deg, #1e3a8a, #ff0044);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        /* === MENU CARD === */
        .menu-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, background-color 0.2s;
            text-align: center;
            padding: 30px 20px;
            background-color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .menu-card:hover {
            background-color: #e9ecef;
            transform: translateY(-5px);
        }
        .menu-card i {
            font-size: 60px;
            margin-bottom: 15px;
            color: #1e3a8a;
            transition: color 0.3s;
        }
        .menu-card:hover i {
            color: #ff0044;
        }
        .menu-card .menu-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #343a40;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Anguli Mart</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Halo, <?= htmlspecialchars($_SESSION['username']); ?>!
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row g-4">
            <!-- PRODUK -->
            <div class="col-md-4">
                <a href="produk.php" style="text-decoration: none;">
                    <div class="menu-card">
                        <i class="bi bi-box-seam"></i>
                        <div class="menu-title">Produk</div>
                    </div>
                </a>
            </div>

            <!-- KASIR -->
            <div class="col-md-4">
                <a href="kasir.php" style="text-decoration: none;">
                    <div class="menu-card">
                        <i class="bi bi-cash-stack"></i>
                        <div class="menu-title">Kasir</div>
                    </div>
                </a>
            </div>

            <!-- LAPORAN -->
            <div class="col-md-4">
                <a href="laporan.php" style="text-decoration: none;">
                    <div class="menu-card">
                        <i class="bi bi-clipboard-data"></i>
                        <div class="menu-title">Laporan</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
