CREATE DATABASE IF NOT EXISTS sweet_treats CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweet_treats;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(120) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'default.jpg'
);
-
CREATE TABLE keranjang (
    id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON DELETE CASCADE,

    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON DELETE CASCADE,

    UNIQUE KEY unique_keranjang (id_user, id_produk)
);

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(12,2) NOT NULL,
    metode_pembayaran VARCHAR(40) NOT NULL,
    status_pembayaran VARCHAR(30) NOT NULL DEFAULT 'Menunggu Konfirmasi',
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_produk INT NOT NULL,
    nama_produk VARCHAR(120) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar) VALUES
('Chocolate Dessert Box', 'Dessert box cokelat dengan lapisan brownies dan cream lembut.', 25000, 20, 'dessert-box.jpg'),
('Strawberry Cheesecake', 'Cheesecake lembut dengan topping stroberi segar.', 30000, 15, 'cheesecake.jpg'),
('Chocolate Brownies', 'Brownies cokelat fudgy dengan rasa cokelat yang kaya.', 20000, 25, 'brownies.jpg'),
('Tiramisu Cup', 'Tiramisu lembut dengan taburan bubuk kakao.', 22000, 18, 'tiramisu.jpg'),
('Pudding Milk', 'Puding susu lembut dengan saus karamel.', 15000, 30, 'pudding.jpg');
