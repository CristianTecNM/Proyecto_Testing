CREATE DATABASE IF NOT EXISTS barberia;
USE barberia;

CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS barberos (
    id_barbero INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100),
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_barbero INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('pendiente', 'completada', 'cancelada') DEFAULT 'pendiente',
    clave_consulta VARCHAR(20) UNIQUE NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS administradores (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Limpiar tablas
TRUNCATE TABLE citas;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE clientes;
TRUNCATE TABLE barberos;
TRUNCATE TABLE servicios;
TRUNCATE TABLE administradores;
SET FOREIGN_KEY_CHECKS = 1;

-- Datos de prueba
INSERT INTO clientes (nombre, telefono) VALUES 
('Juan Perez', '555-0101'),
('Carlos Gomez', '555-0102');

INSERT INTO barberos (nombre, especialidad, usuario, password) VALUES 
('Mario Baracus', 'Corte Clasico', 'mario', '123'),
('Luigi Bros', 'Barba y Bigote', 'luigi', '123');

INSERT INTO servicios (nombre, precio) VALUES 
('Corte Basico', 150.00),
('Corte + Barba', 250.00),
('Perfilado', 100.00);

INSERT INTO administradores (nombre, usuario, password) VALUES 
('Administrador', 'admin', 'admin123');
