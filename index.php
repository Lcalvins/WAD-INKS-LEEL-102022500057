<?php
include 'koneksi.php';

// Ambil statistik data dari database
$total_kamar       = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kamar"))['total'];
$total_penghuni    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penghuni"))['total'];
$total_housekeeper = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM housekeeper"))['total'];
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

    <!-- Sidebar Navigasi Terintegrasi -->
    <div class="sidebar">
        <div class="brand">🏢 Manajemen Kos</div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active">📊 Dashboard</a></li>
            <li><a href="kamar.php">🖈 Modul Kamar</a></li>
            <li><a href="penghuni.php">👥 Modul Penghuni</a></li>
            <li><a href="housekeeper.php">🧹 Modul Housekeeper</a></li>
        </ul>
    </div>

    <!-- Main Content Area -->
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

        <!-- Metric Cards Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Kamar Kos</div>
                <div class="value"><?= $total_kamar; ?></div>
                <div class="subtext">Unit Terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Penghuni</div>
                <div class="value"><?= $total_penghuni; ?></div>
                <div class="subtext">Penyewa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Housekeeper</div>
                <div class="value"><?= $total_housekeeper; ?></div>
                <div class="subtext">Staff Kebersihan</div>
            </div>
        </div>

        <!-- Access Modules Section -->
        <h3 style="margin-bottom: 16px;">Akses Modul Pengelolaan</h3>
        <div class="module-grid">
            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&auto=format&fit=crop&q=80" alt="Kamar">
                <div class="card-body">
                    <h4>Modul Master Kamar</h4>
                    <p>Kelola tipe kamar, ukuran ruangan, harga sewa, dan fasilitas.</p>
                    <a href="kamar.php">Buka Modul Kamar</a>
                </div>
            </div>

            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80" alt="Penghuni">
                <div class="card-body">
                    <h4>Modul Data Penghuni</h4>
                    <p>Pencatatan profil penyewa, nomor identitas KTP, dan kontak darurat.</p>
                    <a href="penghuni.php">Buka Modul Penghuni</a>
                </div>
            </div>

            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=400&auto=format&fit=crop&q=80" alt="Housekeeper">
                <div class="card-body">
                    <h4>Modul Housekeeper</h4>
                    <p>Kelola penjaga kos, tugas kebersihan, dan area penanganan.</p>
                    <a href="housekeeper.php">Buka Modul Housekeeper</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>