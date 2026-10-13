<?php
include 'koneksi.php';

// Hitung statistik singkat dari database
$total_kamar      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kamar"))['total'];
$total_penghuni   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penghuni"))['total'];
$total_staff      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM housekeeper"))['total'];
$total_inventaris = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM inventaris"))['total'];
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

    <!-- Sidebar Left -->
    <div class="sidebar">
        <div class="brand">
            🏢 Manajemen Kos
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active">📊 Dashboard</a></li>
            <li><a href="kamar.php">🖈 Modul Kamar</a></li>
            <li><a href="penghuni.php">👥 Modul Penghuni</a></li>
            <li><a href="housekeeper.php">🧹 Modul Housekeeper</a></li>
            <li><a href="inventaris.php">📦 Modul Inventaris</a></li>
        </ul>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        
        <!-- Top Header -->
        <div class="top-header">
            <div>
                <h1>Dashboard Utama</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Ringkasan operasional dan modul pengelolaan kos.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span style="font-size: 0.875rem; font-weight: 600;">Admin Kos</span>
            </div>
        </div>

        <!-- Metric Cards Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Kamar</div>
                <div class="value"><?= $total_kamar; ?></div>
                <div class="subtext">Unit Terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Penghuni</div>
                <div class="value"><?= $total_penghuni; ?></div>
                <div class="subtext">Penghuni Aktif</div>
            </div>
            <div class="stat-card">
                <div class="label">Housekeeper / Staff</div>
                <div class="value"><?= $total_staff; ?></div>
                <div class="subtext">Petugas Kebersihan</div>
            </div>
            <div class="stat-card">
                <div class="label">Inventaris Aset</div>
                <div class="value"><?= $total_inventaris; ?></div>
                <div class="subtext">Barang Terdata</div>
            </div>
        </div>

        <!-- Feature Modules Section -->
        <h3 style="margin-bottom: 16px;">Akses Modul Pengelolaan</h3>
        <div class="module-grid">
            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&auto=format&fit=crop&q=80" alt="Kamar">
                <div class="card-body">
                    <h4>Modul Master Kamar</h4>
                    <p>Kelola tipe kamar, harga sewa, dan fasilitas.</p>
                    <a href="kamar.php">Buka Modul</a>
                </div>
            </div>

            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80" alt="Penghuni">
                <div class="card-body">
                    <h4>Modul Data Penghuni</h4>
                    <p>Pencatatan data profil penyewa & kontak darurat.</p>
                    <a href="penghuni.php">Buka Modul</a>
                </div>
            </div>

            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=400&auto=format&fit=crop&q=80" alt="Housekeeper">
                <div class="card-body">
                    <h4>Modul Housekeeper</h4>
                    <p>Manajemen penjaga kos dan jadwal kebersihan.</p>
                    <a href="housekeeper.php">Buka Modul</a>
                </div>
            </div>

            <div class="module-card">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&auto=format&fit=crop&q=80" alt="Inventaris">
                <div class="card-body">
                    <h4>Modul Inventaris Aset</h4>
                    <p>Pendataan barang seperti AC, kasur, dan TV.</p>
                    <a href="inventaris.php">Buka Modul</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>