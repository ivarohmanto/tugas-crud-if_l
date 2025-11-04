CREATE DATABASE IF NOT EXISTS speda;
USE speda;
CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  gender VARCHAR(15) NOT NULL
);
INSERT INTO mahasiswa (nim, nama, gender) VALUES
('123240252', 'Iva Rohmanto', 'Laki Laki'),
('132230131', 'Iva Aja', 'Laki Laki'),
('1242673', 'Puan Aja', 'Perempuan');
