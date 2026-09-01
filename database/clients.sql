-- Base de datos y tablas para clientes e interacciones
CREATE DATABASE IF NOT EXISTS panaderia_usuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE panaderia_usuarios;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    empresa VARCHAR(150) DEFAULT NULL,
    correo VARCHAR(200) NOT NULL,
    telefono VARCHAR(40) DEFAULT NULL,
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    creado_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS interacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    tipo VARCHAR(100) DEFAULT 'nota',
    nota TEXT,
    creado_por VARCHAR(150) DEFAULT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de ejemplo: 4 clientes
INSERT INTO clientes (nombre, empresa, correo, telefono, estado) VALUES
('María López','Pastelería López','maria.lopez@example.com','4491234567','activo'),
('Juana Pérez','Panaderías Pérez','juana.perez@example.com','4492345678','activo'),
('Carlos García','Distribuciones García','carlos.garcia@example.com','4493456789','inactivo'),
('Empresa Demo','La Demo S.A.','contacto@demo.com','4494567890','activo');

-- Ejemplo de interacciones
INSERT INTO interacciones (cliente_id, tipo, nota, creado_por) VALUES
(1,'email','Enviado correo de bienvenida','admin'),
(1,'llamada','Contacto telefónico, interés en pedidos grandes','admin'),
(2,'nota','Cliente mayorista - solicita cotización mensual','user'),
(4,'email','Solicitud de catálogo','admin');

SELECT 'Tablas clientes e interacciones creadas y datos de ejemplo insertados.' AS mensaje;
