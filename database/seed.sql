USE todocamisetas_db;

-- ============================
-- CLIENTES
-- ============================
INSERT INTO clientes 
(nombre_comercial, rut, direccion, categoria, contacto_nombre, contacto_correo, porcentaje_oferta)
VALUES
('90minutos', '76123456-7', 'Providencia, Santiago', 'Preferencial', 'Carlos Rojas', 'compras@90minutos.cl', 10.00),
('tdeportes', '76987654-3', 'Puerto Montt, Región de Los Lagos', 'Regular', 'María Torres', 'compras@tdeportes.cl', 0.00);

-- ============================
-- CAMISETAS
-- ============================
INSERT INTO camisetas 
(titulo, club, pais, tipo, color, precio, detalles, sku)
VALUES
('Camiseta Local 2025 - Selección Chilena', 'Selección Chilena', 'Chile', 'Local', 'Rojo, Azul y Blanco', 45000, 'Modelo local temporada 2025.', 'SCL2025L'),

('Camiseta Visita 2025 - Colo Colo', 'Colo Colo', 'Chile', 'Visita', 'Blanco y Negro', 42000, 'Camiseta visita oficial temporada 2025.', 'CC2025V'),

('Camiseta Local 2025 - Real Madrid', 'Real Madrid', 'España', 'Local', 'Blanco', 55000, 'Camiseta local internacional temporada 2025.', 'RM2025L'),

('Camiseta Local 2025 - FC Barcelona', 'FC Barcelona', 'España', 'Local', 'Azul y Grana', 55000, 'Camiseta local internacional temporada 2025.', 'FCB2025L');

-- ============================
-- TALLAS
-- ============================
INSERT INTO tallas (nombre)
VALUES
('S'),
('M'),
('L'),
('XL'),
('XXL'),
('Niño');

-- ============================
-- RELACIÓN CAMISETAS - TALLAS
-- ============================
INSERT INTO camiseta_tallas (camiseta_id, talla_id, stock)
VALUES
(1, 1, 10),
(1, 2, 15),
(1, 3, 20),
(1, 4, 8),

(2, 2, 12),
(2, 3, 18),
(2, 4, 6),

(3, 1, 5),
(3, 2, 10),
(3, 3, 10),
(3, 4, 7),

(4, 1, 6),
(4, 2, 9),
(4, 3, 11),
(4, 4, 5);

-- ============================
-- OFERTAS
-- Solo cliente 90minutos tendrá ofertas especiales
-- ============================
INSERT INTO ofertas (cliente_id, camiseta_id, precio_oferta)
VALUES
(1, 1, 39990),
(1, 2, 37990),
(1, 3, 49990);