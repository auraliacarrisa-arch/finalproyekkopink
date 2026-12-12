-- Database KoPink
-- Cara pakai: import file ini lewat phpMyAdmin

CREATE DATABASE IF NOT EXISTS kopink CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE kopink;

DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS admin;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('Coffee','Milkshake','Pastry') NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    status ENUM('tampil','sembunyi') NOT NULL DEFAULT 'tampil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- akun admin default: username admin, password admin123 (sudah di-hash)
INSERT INTO admin (nama, username, password) VALUES
('Administrator', 'admin', '$2y$10$5ELrQZJyMhoTDesDX/phbukNBdAem6EZYlJKQl1xpXT9ZLLNKmWYy');

INSERT INTO menu (nama, kategori, harga, deskripsi, gambar) VALUES
('Espresso Hot', 'Coffee', 15000, 'Espresso panas dengan rasa kuat dan aroma khas biji kopi lokal pilihan.', 'a33b0b196607ca3a89cd61ef1842ad0f.jpg'),
('Cafe Latte', 'Coffee', 15000, 'Perpaduan espresso dan susu yang lembut, cocok untuk menemani nugas.', '81927ee1cf8fcd7715530b0856cf553d.jpg'),
('Butterscotch Sea Salt', 'Coffee', 15000, 'Kopi susu dengan sirup butterscotch dan sedikit garam laut, manis gurih.', '91f2494ba3493ef7d0b9073c991dbf57.jpg'),
('Strawberry Cream', 'Milkshake', 15000, 'Milkshake stroberi dengan whipped cream di atasnya.', '9cf3b2bee84d68979a133b668a267bc7.jpg'),
('Double Chocolate', 'Milkshake', 15000, 'Milkshake cokelat pekat dengan taburan serpihan cokelat.', 'c0d5b1dd7d657024598c88521994308e.jpg'),
('Vanilla Premium', 'Milkshake', 15000, 'Milkshake vanilla yang creamy dan manisnya pas.', '160f3ea2f9ca057d8b6ca509074531b0.jpg'),
('Croissant Original', 'Pastry', 15000, 'Croissant renyah di luar dan lembut di dalam, dipanggang setiap pagi.', 'fb5a7b4a04fe90e7ad03b98c79d6e836.jpg'),
('Cinnamon Roll', 'Pastry', 15000, 'Roti gulung dengan kayu manis dan glaze manis di atasnya.', '2c49b7c64b85f4ba297636022207f645.jpg'),
('Donut Strawberry', 'Pastry', 15000, 'Donat empuk dengan topping stroberi.', 'e4a5a8e226857e42779a6f0454c3d902.jpg');
