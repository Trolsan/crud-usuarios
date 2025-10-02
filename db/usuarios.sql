-- Base de datos para el sistema CRUD de usuarios
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS crud_usuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_usuarios;

-- Crear tabla usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar algunos usuarios de ejemplo para pruebas
INSERT INTO usuarios (nombres, apellidos, telefono, email) VALUES
('Juan Carlos', 'García López', '1234567890', 'juan.garcia@email.com'),
('María Elena', 'Rodríguez Martín', '0987654321', 'maria.rodriguez@email.com'),
('Pedro Antonio', 'Fernández Silva', '5551234567', 'pedro.fernandez@email.com'),
('Ana Sofía', 'Morales Castro', '7778889999', 'ana.morales@email.com');
