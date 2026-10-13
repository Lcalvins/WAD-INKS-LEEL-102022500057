<?php
include 'koneksi.php';

// Ambil total kamar saja dari database
$total_kamar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kamar"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sidebar Navigasi -->
    <div class="sidebar">
        <div class="brand">🏢 Manajemen Kos</div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active">📊 Dashboard</a></li>
            <li><a href="kamar.php">🖈 Modul Kamar</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Header Atas -->
        <div class="top-header">
            <div>
                <h1>Dashboard Utama</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Selamat datang di Sistem Manajemen Kos & Properti.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span style="font-size: 0.875rem; font-weight: 600;">Admin / Leel</span>
            </div>
        </div>

        <!-- Metric Card -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Kamar Kos</div>
                <div class="value"><?= $total_kamar; ?></div>
                <div class="subtext">Unit Terdaftar</div>
            </div>
        </div>

        <!-- Module Card (Hanya Kamar) -->
        <h3 style="margin-bottom: 16px;">Modul Utama</h3>
        <div class="module-grid">
            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&auto=format&fit=crop&q=80" alt="Kamar">
                <div class="card-body">
                    <h4>Modul Master Kamar</h4>
                    <p>Kelola tipe kamar, ukuran ruangan, harga sewa, dan fasilitas.</p>
                    <a href="kamar.php">Buka Modul Kamar</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>