CREATE DATABASE IF NOT EXISTS naisha_bakery;
USE naisha_bakery;

-- Tabel Produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    keterangan VARCHAR(150) DEFAULT NULL,
    harga INT NOT NULL,
    gambar_url VARCHAR(255) DEFAULT ''
);

-- Tabel Pesanan
CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    jumlah INT NOT NULL,
    total_harga INT NOT NULL,
    catatan TEXT,
    tanggal_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Data Produk Naisha Bakery (gambar_url dikosongkan untuk Anda isi nanti)
INSERT INTO produk (nama_produk, keterangan, harga, gambar_url) VALUES
('Roti Sobek Isi 6', 'Kardus ukuran 20x20', 14500, 'img/sobek-isi6.jpg'),
('Bolu Ring 20', 'Kardus ukuran 20x20', 20000, 'img/bolu-ring.jpg'),
('Roti Pisang Coklat', 'Varian manis coklat', 17500, 'img/roti-coklat.jpg'),
('Bolu Kotak Ukuran 20', 'Kardus ukuran 20x20', 28000, 'img/bolu-kotak.jpg'),
('Roti Sobek Ring 20 (Isi 6)', 'Kardus ukuran 20x20', 14500, 'img/ring-isi6.jpg'),
('Roti Kasur Ukuran 20 (Isi 12)', 'Kardus ukuran 20x20', 23000, 'img/roti-kasur.jpg'),
('Roti Sobek Ring 20 (Isi 7)', 'Kardus ukuran 20x20', 16500, 'img/ring-isi7.jpg'),
('Bolu Ring 15', 'Kardus ukuran 15x15', 10000, 'img/bolu-ring15.jpg'),
('Bolu Ban Lamaran (Ukuran 24)', 'Cocok untuk acara lamaran/hantaran', 55000, 'img/bolu-ban.jpg'),
('Bolu Ban Lamaran (Ukuran 28)', 'Cocok untuk acara lamaran/hantaran', 65000, 'img/bolu-ban.jpg');