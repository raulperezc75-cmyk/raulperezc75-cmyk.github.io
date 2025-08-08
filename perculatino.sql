
CREATE DATABASE IF NOT EXISTS Drumline CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE Drumline;

-- Tabla de mensajes de contacto
CREATE TABLE IF NOT EXISTS mensajes_contacto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  mensaje TEXT NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de músicos
CREATE TABLE IF NOT EXISTS musicos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  instrumento VARCHAR(100),
  pais VARCHAR(100),
  biografia TEXT,
  foto_url VARCHAR(255),
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
