<?php include 'koneksi.php';
$wa = 'https://wa.me/6285747788526?text=' . rawurlencode('Halo Naisha Bakery, saya mau pesan roti ulang tahun.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Naisha Bakery, roti dan bolu dari Kudus</title>
<link href="https://fonts.googleapis.com/css2?family=Lobster&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body class="toko">
<header class="atas">
  <a class="merek" href="index.php">Naisha</a>
  <nav><a href="#menu">Menu</a><a href="#ultah">Roti ultah</a><a href="#lokasi">Lokasi</a><a href="login.php">Admin</a></nav>
</header>

<section class="hero">
  <div>
    <h1>Empuk, wangi, enak disobek rame-rame.</h1>
    <p>Roti dan bolu buatan Honggosoco, Jekulo, Kudus. Pas untuk arisan, pengajian, sampai hantaran lamaran.</p>
    <a class="tombol" href="#menu">Pilih roti</a>
  </div>
  <img src="img/roti-kasur.jpg" alt="Roti kasur Naisha isi 12">
</section>

<main id="menu">
  <h2>Mau yang mana hari ini?</h2>
  <div class="grid">
<?php
$query = mysqli_query($conn, "SELECT * FROM produk WHERE nama_produk <> 'Roti Sobek Ring 15' ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($query)) :
    $gambar = !empty($row['gambar_url']) ? $row['gambar_url'] : 'https://placehold.co/600x600/f7e3b5/8c1c13?text=Naisha';
?>
    <a class="item" href="pesan.php?id=<?= $row['id'] ?>">
      <img src="<?= htmlspecialchars($gambar) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" loading="lazy">
      <h3><?= htmlspecialchars($row['nama_produk']) ?></h3>
      <p><?= htmlspecialchars($row['keterangan']) ?></p>
      <div class="bawah"><strong>Rp <?= number_format($row['harga'], 0, ',', '.') ?></strong><span>Pesan</span></div>
    </a>
<?php endwhile; ?>
  </div>
</main>

<section class="ultah" id="ultah">
  <h2>Mau roti ulang tahun?</h2>
  <p>Untuk pemesanan roti ultah, langsung chat kami lewat WhatsApp.</p>
  <a class="tombol" href="<?= $wa ?>" target="_blank" rel="noopener">Chat WhatsApp 0857-4778-8526</a>
</section>

<footer id="lokasi"><strong>Naisha Cake &amp; Bakery</strong><br>RT.4/RW.1, Gerbongan, Honggosoco, Kec. Jekulo, Kabupaten Kudus, Jawa Tengah 59382<br><a href="https://www.google.com/maps/search/?api=1&amp;query=Roti+Naisha+Cake+%26+Bakery%2C+Honggosoco%2C+Jekulo%2C+Kudus" target="_blank" rel="noopener"><u>Buka di Google Maps</u></a></footer>
</body>
</html>
