<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id         = mysqli_real_escape_string($koneksi, $_POST['id_kamar']);
    $nomor_kamar = mysqli_real_escape_string($koneksi, $_POST['nomor_kamar']);
    $tipe       = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $harga      = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $status     = mysqli_real_escape_string($koneksi, $_POST['status']);

    if (empty($id)) {
        $query = "INSERT INTO kamar (nomor_kamar, tipe, harga, status) VALUES ('$nomor_kamar', '$tipe', '$harga', '$status')";
    } else {
        $query = "UPDATE kamar SET nomor_kamar='$nomor_kamar', tipe='$tipe', harga='$harga', status='$status' WHERE id_kamar='$id'";
    }
    mysqli_query($koneksi, $query);+
    header("Location: kamar.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kamar WHERE id_kamar='$id'");
    header("Location: kamar.php");
    exit();
}

$edit_data = ['id_kamar' => '', 'nomor_kamar' => '', 'tipe' => '', 'harga' => '', 'status' => 'Tersedia'];
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $result = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id_kamar='$id'");
    if (mysqli_num_rows($result) > 0) {
        $edit_data = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Kamar - Sistem Manajemen Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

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

    <div class="main-content">
        <div class="top-header">
            <div>
                <h1>Modul Master Kamar</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola unit kamar, tipe, tarif sewa, dan ketersediaan.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span style="font-size: 0.875rem; font-weight: 600;">Admin / Leel</span>
            </div>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="id_kamar" value="<?= htmlspecialchars($edit_data['id_kamar']); ?>">
            
            <label>Nomor Kamar:</label>
            <input type="text" name="nomor_kamar" value="<?= htmlspecialchars($edit_data['nomor_kamar']); ?>" required placeholder="Contoh: 101, A-02">

            <label>Tipe Kamar:</label>
            <input type="text" name="tipe" value="<?= htmlspecialchars($edit_data['tipe']); ?>" required placeholder="Contoh: Standard / Deluxe / VIP">

            <label>Harga Sewa (/bulan):</label>
            <input type="number" name="harga" value="<?= htmlspecialchars($edit_data['harga']); ?>" required placeholder="Contoh: 1500000">

            <label>Status Kamar:</label>
            <select name="status" required style="width: 100%; padding: 10px 14px; margin-bottom: 16px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.9rem;">
                <option value="Tersedia" <?= $edit_data['status'] == 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                <option value="Terisi" <?= $edit_data['status'] == 'Terisi' ? 'selected' : ''; ?>>Terisi</option>
                <option value="Perbaikan" <?= $edit_data['status'] == 'Perbaikan' ? 'selected' : ''; ?>>Dalam Perbaikan</option>
            </select>

            <button type="submit" name="simpan">Simpan Data Kamar</button>
        </form>

        <h3 style="margin-bottom: 16px;">Daftar Unit Kamar</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kamar</th>
                    <th>Tipe</th>
                    <th>Harga / Bln</th>
                    <th>Status</th>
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
                    <td><b>Kamar <?= htmlspecialchars($row['nomor_kamar']); ?></b></td>
                    <td><?= htmlspecialchars($row['tipe']); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <?php 
                        if ($row['status'] == 'Tersedia') {
                            echo '<span style="color: var(--success); font-weight: 600;">Tersedia</span>';
                        } else if ($row['status'] == 'Terisi') {
                            echo '<span style="color: var(--danger); font-weight: 600;">Terisi</span>';
                        } else {
                            echo '<span style="color: #f59e0b; font-weight: 600;">Dalam Perbaikan</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <a href="kamar.php?edit=<?= $row['id_kamar']; ?>">Edit</a> | 
                        <a href="kamar.php?hapus=<?= $row['id_kamar']; ?>" onclick="return confirm('Yakin hapus data kamar ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>