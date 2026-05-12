-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS sportcenter_db;
USE sportcenter_db;

-- Tabla de Categorías
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Tabla de Activos (Inventario)
CREATE TABLE IF NOT EXISTS assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category_id INT,
    total_stock INT DEFAULT 0,
    available_stock INT DEFAULT 0,
    rented_stock INT DEFAULT 0,
    maintenance_stock INT DEFAULT 0,
    price_per_hour DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('Disponible', 'Stock Bajo', 'Agotado', 'Mantenimiento') DEFAULT 'Disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Tabla de Tickets
CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    priority ENUM('Baja', 'Media', 'Alta', 'Crítica') DEFAULT 'Media',
    status ENUM('Abierto', 'En Proceso', 'Resuelto', 'Cerrado') DEFAULT 'Abierto',
    asset_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE SET NULL
);

-- Datos iniciales (Seeders)
INSERT IGNORE INTO categories (name) VALUES ('Balones'), ('Raquetas'), ('Equipamiento'), ('Indumentaria');

INSERT IGNORE INTO assets (name, category_id, total_stock, available_stock, price_per_hour, status) VALUES 
('Balón de Fútbol', 1, 25, 15, 5000, 'Disponible'),
('Balón de Básquet', 1, 15, 10, 5000, 'Disponible'),
('Raqueta de Tenis', 2, 20, 5, 10000, 'Disponible'),
('Red de Vóley', 3, 4, 1, 12000, 'Stock Bajo');

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

