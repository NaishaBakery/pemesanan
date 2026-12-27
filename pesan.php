<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id AND nama_produk <> 'Roti Sobek Ring 15'");
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    echo "Produk tidak ditemukan!";
    exit;
}

$sukses = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
    $no_hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jumlah  = intval($_POST['jumlah']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $total   = $jumlah * $produk['harga'];

    $insert = mysqli_query($conn, "INSERT INTO pesanan (produk_id, nama_pemesan, no_hp, alamat, jumlah, total_harga, catatan) 
                                   VALUES ($id, '$nama', '$no_hp', '$alamat', $jumlah, $total, '$catatan')");
    if ($insert) {
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan - <?= htmlspecialchars($produk['nama_produk']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf8f5; }
        .navbar { background-color: #8b4513; }
    </style>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">← Kembali ke Menu</a>
        <a href="login.php" class="btn btn-outline-light btn-sm">Login Admin</a>
    </div>
</nav>

<div class="container my-4" style="max-width: 600px;">
    <?php if ($sukses): ?>
        <div class="alert alert-success shadow-sm">
            <h5 class="alert-heading fw-bold">Pesanan Berhasil!</h5>
            <p class="mb-2">Terima kasih <b><?= htmlspecialchars($nama); ?></b>, pesanan Anda untuk <b><?= $jumlah; ?>x <?= htmlspecialchars($produk['nama_produk']); ?></b> telah kami terima.</p>
            <p class="mb-3">Total yang harus dibayar: <b>Rp <?= number_format($total, 0, ',', '.'); ?></b></p>
            <a href="index.php" class="btn btn-success btn-sm">Pesan Lagi</a>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0 overflow-hidden">
            <?php if (!empty($produk['gambar_url'])): ?>
                <img src="<?= htmlspecialchars($produk['gambar_url']); ?>" class="w-100" alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
            <?php endif; ?>
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($produk['nama_produk']); ?></h4>
                <p class="text-muted small mb-2"><?= htmlspecialchars($produk['keterangan']); ?></p>
                <h5 class="text-danger fw-bold mb-4">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?> / pcs</h5>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. WhatsApp / HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman / Pengambilan</label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pesanan</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" value="1" required oninput="hitungTotal()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional, misal: request topping)</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="p-3 bg-light rounded mb-4">
                        <span class="text-muted">Total Harga:</span>
                        <h4 class="fw-bold text-dark mb-0" id="total_display">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></h4>
                    </div>
                    <button type="submit" class="btn w-100 text-white fw-bold" style="background-color: #d2691e;">Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    const hargaSatuan = <?= $produk['harga']; ?>;
    function hitungTotal() {
        const jml = document.getElementById('jumlah').value || 1;
        const total = jml * hargaSatuan;
        document.getElementById('total_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }
</script>
</body>
</html>