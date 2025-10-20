-- Base de datos para Sistema de Reservas de Restaurante
-- Creado para proyecto de bachillerato

CREATE DATABASE IF NOT EXISTS restaurante_reservas;
USE restaurante_reservas;

-- Tabla de mesas
CREATE TABLE mesas (
    id_mesa INT PRIMARY KEY AUTO_INCREMENT,
    numero_mesa INT NOT NULL UNIQUE,
    capacidad INT NOT NULL,
    estado ENUM('disponible', 'ocupada', 'mantenimiento') DEFAULT 'disponible'
);

-- Tabla de clientes (simplificada, sin login)
CREATE TABLE clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(100)
);

-- Tabla de reservas
CREATE TABLE reservas (
    id_reserva INT PRIMARY KEY AUTO_INCREMENT,
    codigo_reserva VARCHAR(10) NOT NULL UNIQUE,
    id_cliente INT,
    id_mesa INT,
    fecha_reserva DATE NOT NULL,
    hora_reserva TIME NOT NULL,
    numero_personas INT NOT NULL,
    estado ENUM('confirmada', 'cancelada') DEFAULT 'confirmada',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa)
);

-- Insertar mesas de ejemplo
INSERT INTO mesas (numero_mesa, capacidad) VALUES
(1, 2),
(2, 2),
(3, 4),
(4, 4),
(5, 6),
(6, 6),
(7, 8),
(8, 2),
(9, 4),
(10, 8);

-- Usuario admin simple (para el panel administrativo)
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insertar admin por defecto (usuario: admin, password: admin123)
INSERT INTO admin (usuario, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');