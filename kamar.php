<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id             = $_POST['id_kamar'];
    $nomor_kamar    = $_POST['nomor_kamar'];
    $tipe_kamar     = $_POST['tipe_kamar'];
    $ukuran_ruangan = $_POST['ukuran_ruangan'];
    $harga_sewa     = $_POST['harga_sewa'];
    $fasilitas      = $_POST['fasilitas'];

    if ($id == "") {
        $query = "INSERT INTO kamar (nomor_kamar, tipe_kamar, ukuran_ruangan, harga_sewa, fasilitas) 
                  VALUES ('$nomor_kamar', '$tipe_kamar', '$ukuran_ruangan', '$harga_sewa', '$fasilitas')";
    } else {
        $query = "UPDATE kamar SET 
                  nomor_kamar='$nomor_kamar', tipe_kamar='$tipe_kamar', ukuran_ruangan='$ukuran_ruangan', 
                  harga_sewa='$harga_sewa', fasilitas='$fasilitas' WHERE id_kamar='$id'";
    }
    mysqli_query($koneksi, $query);
    header("Location: kamar.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kamar WHERE id_kamar='$id'");
    header("Location: kamar.php");
}

$edit_data = ['id_kamar' => '', 'nomor_kamar' => '', 'tipe_kamar' => '', 'ukuran_ruangan' => '', 'harga_sewa' => '', 'fasilitas' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id_kamar='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Master Kamar - Sistem Manajemen Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sidebar Navigasi -->
    <div class="sidebar">
        <div class="brand">🏢 Manajemen Kos</div>
        <ul class="sidebar-menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="kamar.php" class="active">🖈 Modul Kamar</a></li>
            <li><a href="penghuni.php">👥 Modul Penghuni</a></li>
            <li><a href="housekeeper.php">🧹 Modul Housekeeper</a></li>
            <li><a href="inventaris.php">📦 Modul Inventaris</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Header Atas -->
        <div class="top-header">
            <div>
                <h1>Modul Master Kamar</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola data tipe kamar, harga sewa, dan fasilitas kos.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span style="font-size: 0.875rem; font-weight: 600;">Admin Kos</span>
            </div>
        </div>

        <!-- Form Input / Edit Data -->
        <form method="POST" action="">
            <input type="hidden" name="id_kamar" value="<?= $edit_data['id_kamar']; ?>">
            
            <label>Nomor Kamar:</label>
            <input type="text" name="nomor_kamar" value="<?= $edit_data['nomor_kamar']; ?>" required placeholder="Contoh: A-01">

            <label>Tipe Kamar:</label>
            <input type="text" name="tipe_kamar" value="<?= $edit_data['tipe_kamar']; ?>" placeholder="Contoh: Deluxe / Standard" required>

            <label>Ukuran Ruangan:</label>
            <input type="text" name="ukuran_ruangan" value="<?= $edit_data['ukuran_ruangan']; ?>" placeholder="Contoh: 3x4 m" required>

            <label>Harga Sewa (Rp):</label>
            <input type="number" name="harga_sewa" value="<?= $edit_data['harga_sewa']; ?>" placeholder="Contoh: 1500000" required>

            <label>Fasilitas:</label>
            <textarea name="fasilitas" required placeholder="Contoh: AC, Kamar Mandi Dalam, Kasur Springbed"><?= $edit_data['fasilitas']; ?></textarea>

            <button type="submit" name="simpan">Simpan Data Kamar</button>
        </form>

        <!-- Tabel Data -->
        <h3 style="margin-bottom: 16px;">Daftar Kamar Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Kamar</th>
                    <th>Tipe</th>
                    <th>Ukuran</th>
                    <th>Harga Sewa</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM kamar ORDER BY id_kamar DESC");
                while ($row = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><b><?= $row['nomor_kamar']; ?></b></td>
                    <td><?= $row['tipe_kamar']; ?></td>
                    <td><?= $row['ukuran_ruangan']; ?></td>
                    <td>Rp <?= number_format($row['harga_sewa'], 0, ',', '.'); ?></td>
                    <td><?= $row['fasilitas']; ?></td>
                    <td>
                        <a href="kamar.php?edit=<?= $row['id_kamar']; ?>">Edit</a> | 
                        <a href="kamar.php?hapus=<?= $row['id_kamar']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</body>
</html>