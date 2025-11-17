-- ========================================
-- FORTRESS AUTH - SCRIPT DE BASE DE DATOS
-- ========================================
-- Sistema de Login y Gestión de Sesiones
-- Universidad Técnica Particular de Loja
-- ========================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS login_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE login_system;

-- Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL COMMENT 'Hash bcrypt de la contraseña',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tabla de usuarios del sistema';

-- Verificar que se creó correctamente
SHOW TABLES;
DESCRIBE usuarios;

-- Datos de ejemplo (OPCIONAL - solo para pruebas)
-- Contraseña: Test1234
-- INSERT INTO usuarios (nombre, correo, contrasena) VALUES
-- ('Usuario Demo', 'demo@utpl.edu.ec', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY2VvxZqGdBq0yu');
