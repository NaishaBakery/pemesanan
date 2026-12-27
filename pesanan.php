<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: wajib login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Proses Ubah Status Pesanan
if (isset($_POST['update_status'])) {
    $id_pesanan = intval($_POST['id_pesanan']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pesanan SET status = '$status_baru' WHERE id = $id_pesanan");
    header("Location: pesanan.php");
    exit;
}

// Proses Hapus Pesanan
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pesanan WHERE id = $id_hapus");
    header("Location: pesanan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Naisha Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf8f5; }
        .navbar { background-color: #8b4513; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🍞 Naisha Bakery - Admin</a>
        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2">Lihat Katalog</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout (<?= htmlspecialchars($_SESSION['admin_username']); ?>)</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <h3 class="fw-bold mb-4" style="color: #5c2e0e;">Kelola Pesanan Masuk</h3>
    <div class="table-responsive bg-white rounded shadow-sm p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pemesan</th>
                    <th>Produk</th>
                    <th>Jml</th>
                    <th>Total</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = "SELECT p.*, pr.nama_produk 
                        FROM pesanan p 
                        JOIN produk pr ON p.produk_id = pr.id 
                        ORDER BY p.tanggal_pesan DESC";
                $query = mysqli_query($conn, $sql);
                if (mysqli_num_rows($query) == 0):
                ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                    </tr>
                <?php
                endif;
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="small"><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])); ?></td>
                    <td>
                        <b><?= htmlspecialchars($row['nama_pemesan']); ?></b><br>
                        <small class="text-muted"><?= htmlspecialchars($row['no_hp']); ?></small><br>
                        <small class="text-muted"><?= htmlspecialchars($row['alamat']); ?></small>
                    </td>
                    <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td><?= $row['jumlah']; ?></td>
                    <td class="fw-bold text-danger">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    <td class="small"><?= !empty($row['catatan']) ? htmlspecialchars($row['catatan']) : '-'; ?></td>
                    <td>
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="id_pesanan" value="<?= $row['id']; ?>">
                            <select name="status" class="form-select form-select-sm" style="width: 120px;">
                                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Diproses" <?= $row['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="Dibatalkan" <?= $row['status'] == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <a href="pesanan.php?hapus=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>