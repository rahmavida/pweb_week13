CREATE DATABASE IF NOT EXISTS multi_user;
USE multi_user;

CREATE TABLE IF NOT EXISTS user (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level VARCHAR(20) NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB;

-- password sudah di-hash (bcrypt). Password aslinya:
-- admin / admin123, pegawai / pegawai123, pengurus / pengurus123
INSERT INTO user (nama, username, password, level) VALUES
('Admin Sekolah', 'admin', '$2y$12$jw3Yw8.X9Xz5JS58tF958uQ24O00Lydj8HU7Sig4OSl4pHvNVx0Kq', 'admin'),
('Budi Pegawai', 'pegawai', '$2y$12$oWu5wyCtbB5ggKbyWq4YfecK2m/DKH/Q8jNLRHW2tPOLaGPugUhWe', 'pegawai'),
('Citra Pengurus', 'pengurus', '$2y$12$8RwRu3.MulqA6WS8fxTU0.N9JnOXpfW4C8S.1XF8fhpxJeK9jL6qG', 'pengurus');

-- tabel riwayat aktivitas (untuk dasbor)
CREATE TABLE IF NOT EXISTS aktivitas (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE = InnoDB;
