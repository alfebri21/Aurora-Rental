CREATE DATABASE IF NOT EXISTS aurora_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aurora_rental;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cars (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(80) NOT NULL,
  description VARCHAR(180) NOT NULL,
  self_drive_price BIGINT UNSIGNED NOT NULL DEFAULT 0,
  with_driver_price BIGINT UNSIGNED NOT NULL DEFAULT 0,
  driver_only TINYINT(1) NOT NULL DEFAULT 0,
  image_path VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun awal: admin / AuroraAdmin2026!
-- Jika SQL diimpor ulang, akun admin akan disetel kembali ke kredensial awal ini.
INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$12$27K8Jaf2XYvAmbpinD33meE5y93vFFcOIQbeabWAiUlM8FM8D3slO')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

INSERT INTO cars (name,category,description,self_drive_price,with_driver_price,driver_only,image_path,sort_order)
SELECT * FROM (
 SELECT 'Toyota All-New Avanza','MPV','Pilihan keluarga',300000,525000,0,'image/avanza.png',1 UNION ALL
 SELECT 'Mitsubishi Xpander','MPV','Nyaman dan lega',350000,600000,0,'image/xpander.png',2 UNION ALL
 SELECT 'Toyota Innova Reborn','MPV Premium','Kenyamanan ekstra',450000,750000,0,'image/innova.png',3 UNION ALL
 SELECT 'Toyota Alphard','Luxury MPV','Perjalanan berkelas',0,4200000,1,'image/alphard.png',4 UNION ALL
 SELECT 'Toyota Hiace Commuter','Minibus','Pilihan perjalanan rombongan',0,1800000,1,'image/hiace.png',5
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM cars LIMIT 1);


-- Pastikan tarif armada khusus sopir tidak kosong pada database yang sudah pernah dibuat.
UPDATE cars SET self_drive_price=0, with_driver_price=4200000, driver_only=1
WHERE name LIKE '%Alphard%';
UPDATE cars SET self_drive_price=0, with_driver_price=1800000, driver_only=1
WHERE name LIKE '%Hiace%';
