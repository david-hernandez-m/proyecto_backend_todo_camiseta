DROP DATABASE IF EXISTS todocamisetas_db;
CREATE DATABASE todocamisetas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE todocamisetas_db;

-- ============================
-- TABLA: clientes
-- ============================
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_comercial VARCHAR(100) NOT NULL,
    rut VARCHAR(20) NOT NULL UNIQUE,
    direccion VARCHAR(150) NOT NULL,
    categoria ENUM('Regular', 'Preferencial') NOT NULL DEFAULT 'Regular',
    contacto_nombre VARCHAR(100) NOT NULL,
    contacto_correo VARCHAR(120) NOT NULL,
    porcentaje_oferta DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================
-- TABLA: camisetas
-- ============================
CREATE TABLE camisetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    club VARCHAR(100) NOT NULL,
    pais VARCHAR(80) NOT NULL,
    tipo VARCHAR(80) NOT NULL,
    color VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    detalles TEXT,
    sku VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================
-- TABLA: tallas
-- ============================
CREATE TABLE tallas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================
-- TABLA INTERMEDIA: camiseta_tallas
-- Relación muchos a muchos entre camisetas y tallas
-- ============================
CREATE TABLE camiseta_tallas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    camiseta_id INT NOT NULL,
    talla_id INT NOT NULL,
    stock INT NOT NULL DEFAULT 0,

    CONSTRAINT fk_camiseta_tallas_camiseta
        FOREIGN KEY (camiseta_id) REFERENCES camisetas(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_camiseta_tallas_talla
        FOREIGN KEY (talla_id) REFERENCES tallas(id)
        ON DELETE CASCADE,

    CONSTRAINT uq_camiseta_talla UNIQUE (camiseta_id, talla_id)
);

-- ============================
-- TABLA: ofertas
-- Precio especial por cliente y camiseta
-- ============================
CREATE TABLE ofertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    camiseta_id INT NOT NULL,
    precio_oferta DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_ofertas_cliente
        FOREIGN KEY (cliente_id) REFERENCES clientes(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_ofertas_camiseta
        FOREIGN KEY (camiseta_id) REFERENCES camisetas(id)
        ON DELETE CASCADE,

    CONSTRAINT uq_cliente_camiseta_oferta UNIQUE (cliente_id, camiseta_id)
);