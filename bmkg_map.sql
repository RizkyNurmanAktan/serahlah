-- SQL untuk membuat database & tabel demo BMKG map (MySQL/MariaDB)
CREATE DATABASE IF NOT EXISTS bmkg_map CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bmkg_map;

CREATE TABLE IF NOT EXISTS stations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  code VARCHAR(50),
  type VARCHAR(100),
  province VARCHAR(100),
  latitude DOUBLE,
  longitude DOUBLE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS earthquakes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  magnitude DECIMAL(3,1),
  depth_km INT,
  time_wib DATETIME,
  place VARCHAR(200),
  latitude DOUBLE,
  longitude DOUBLE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- Contoh data stations
INSERT INTO stations (name,code,type,province,latitude,longitude) VALUES
('BMKG Stasiun Meteorologi Sultan Thaha Jambi','STJBI','Meteorologi','Jambi',-1.61,103.6131),
('Pos Hujan Muaro Jambi','PHMJB','Hidrologi','Jambi',-1.40,103.92),
('Pos Iklim Sarolangun','PI-SRL','Klimatologi','Jambi',-1.995,103.376);

-- Contoh data earthquakes
INSERT INTO earthquakes (magnitude,depth_km,time_wib,place,latitude,longitude) VALUES
(4.7,10,'2025-08-18 14:23:00','Barat Daya Painan',-2.5,101.0),
(5.2,15,'2025-08-16 03:11:00','Tenggara Pagar Alam',-3.5,104.5);
