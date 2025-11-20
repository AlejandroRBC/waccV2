-- Schema para sistema_costumbres
CREATE DATABASE IF NOT EXISTS sistema_costumbres CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_costumbres;

CREATE TABLE IF NOT EXISTS costumbres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  descripcion TEXT,
  origen VARCHAR(255),
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comunidades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  ubicacion VARCHAR(255),
  descripcion TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS festividades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  fecha DATE,
  comunidad_id INT,
  descripcion TEXT,
  FOREIGN KEY (comunidad_id) REFERENCES comunidades(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS participantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  rol VARCHAR(255),
  comunidad_id INT,
  FOREIGN KEY (comunidad_id) REFERENCES comunidades(id) ON DELETE SET NULL
) ENGINE=InnoDB;
