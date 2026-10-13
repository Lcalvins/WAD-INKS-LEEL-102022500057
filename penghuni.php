<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id             = $_POST['id_penghuni'];
    $nama_lengkap   = $_POST['nama_lengkap'];
    $no_ktp         = $_POST['no_ktp'];
    $pekerjaan      = $_POST['pekerjaan'];
    $kontak_darurat = $_POST['kontak_darurat'];

    if ($id == "") {
        $query = "INSERT INTO penghuni (nama_lengkap, no_ktp, pekerjaan, kontak_darurat) 
                  VALUES ('$nama_lengkap', '$no_ktp', '$pekerjaan', '$kontak_darurat')";
    } else {
        $query = "UPDATE penghuni SET 
                  nama_lengkap='$nama_lengkap', no_ktp='$no_ktp', pekerjaan='$pekerjaan', 
                  kontak_darurat='$kontak_darurat' WHERE id_penghuni='$id'";
    }
    mysqli_query($koneksi, $query);
    header("Location: penghuni.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM penghuni WHERE id_penghuni='$id'");
    header("Location: penghuni.php");
}

$edit_data = ['id_penghuni' => '', 'nama_lengkap' => '', 'no_ktp' => '', 'pekerjaan' => '', 'kontak_darurat' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM penghuni WHERE id_penghuni='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Data Penghuni - Sistem Manajemen Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sidebar Navigasi -->
    <div class="sidebar">
        <div class="brand">🏢 Manajemen Kos</div>
        <ul class="sidebar-menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="kamar.php">🖈 Modul Kamar</a></li>
            <li><a href="penghuni.php" class="active">👥 Modul Penghuni</a></li>
            <li><a href="housekeeper.php">🧹 Modul Housekeeper</a></li>
            <li><a href="inventaris.php">📦 Modul Inventaris</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Header Atas -->
        <div class="top-header">
            <div>
                <h1>Modul Data Penghuni</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola profil penyewa/penghuni kos dan identitasnya.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span style="font-size: 0.875rem; font-weight: 600;">Admin Kos</span>
            </div>
        </div>

        <!-- Form Input / Edit Data -->
        <form method="POST" action="">
            <input type="hidden" name="id_penghuni" value="<?= $edit_data['id_penghuni']; ?>">
            
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" value="<?= $edit_data['nama_lengkap']; ?>" required placeholder="Contoh: Budi Santoso">

            <label>Nomor KTP / Identitas:</label>
            <input type="text" name="no_ktp" value="<?= $edit_data['no_ktp']; ?>" required placeholder="Contoh: 3271234567890001">

            <label>Pekerjaan:</label>
            <input type="text" name="pekerjaan" value="<?= $edit_data['pekerjaan']; ?>" required placeholder="Contoh: Mahasiswa / Karyawan">

            <label>Kontak Darurat:</label>
            <input type="text" name="kontak_darurat" value="<?= $edit_data['kontak_darurat']; ?>" required placeholder="Contoh: 08123456789 (Ibu)">

            <button type="submit" name="simpan">Simpan Data Penghuni</button>
        </form>

        <!-- Tabel Data -->
        <h3 style="margin-bottom: 16px;">Daftar Penghuni Kos</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>No KTP</th>
                    <th>Pekerjaan</th>
                    <th>Kontak Darurat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM penghuni ORDER BY id_penghuni DESC");
                while ($row = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><b><?= $row['nama_lengkap']; ?></b></td>
                    <td><?= $row['no_ktp']; ?></td>
                    <td><?= $row['pekerjaan']; ?></td>
                    <td><?= $row['kontak_darurat']; ?></td>
                    <td>
                        <a href="penghuni.php?edit=<?= $row['id_penghuni']; ?>">Edit</a> | 
                        <a href="penghuni.php?hapus=<?= $row['id_penghuni']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</body>
</html>