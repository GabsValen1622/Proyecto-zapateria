-- ============================================================
--  Piso Firme · Sistema de inventario para zapatería
--  Motor: PostgreSQL 14+
--  Uso:  psql -U gabriela -d zapateria_db -f schema.sql
-- ============================================================

BEGIN;

DROP TABLE IF EXISTS movimientos CASCADE;
DROP TABLE IF EXISTS productos   CASCADE;
DROP TABLE IF EXISTS proveedores CASCADE;
DROP TABLE IF EXISTS categorias  CASCADE;
DROP TABLE IF EXISTS usuarios    CASCADE;

-- ------------------------------------------------------------
--  Usuarios
-- ------------------------------------------------------------
CREATE TABLE usuarios (
    id            SERIAL PRIMARY KEY,
    nombre        VARCHAR(120) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol           VARCHAR(20)  NOT NULL DEFAULT 'vendedor'
                  CHECK (rol IN ('admin', 'vendedor')),
    activo        BOOLEAN      NOT NULL DEFAULT TRUE,
    creado_en     TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ------------------------------------------------------------
--  Categorías
-- ------------------------------------------------------------
CREATE TABLE categorias (
    id          SERIAL PRIMARY KEY,
    nombre      VARCHAR(80)  NOT NULL UNIQUE,
    descripcion TEXT,
    creado_en   TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ------------------------------------------------------------
--  Proveedores
-- ------------------------------------------------------------
CREATE TABLE proveedores (
    id         SERIAL PRIMARY KEY,
    nombre     VARCHAR(150) NOT NULL,
    contacto   VARCHAR(120),
    telefono   VARCHAR(30),
    email      VARCHAR(150),
    direccion  TEXT,
    creado_en  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- ------------------------------------------------------------
--  Productos (calzado)
-- ------------------------------------------------------------
CREATE TABLE productos (
    id            SERIAL PRIMARY KEY,
    codigo        VARCHAR(40)  NOT NULL UNIQUE,
    nombre        VARCHAR(150) NOT NULL,
    descripcion   TEXT,
    categoria_id  INTEGER REFERENCES categorias(id)  ON DELETE SET NULL,
    proveedor_id  INTEGER REFERENCES proveedores(id) ON DELETE SET NULL,
    marca         VARCHAR(80),
    talla         VARCHAR(10),
    color         VARCHAR(40),
    precio_compra NUMERIC(10,2) NOT NULL DEFAULT 0 CHECK (precio_compra >= 0),
    precio_venta  NUMERIC(10,2) NOT NULL DEFAULT 0 CHECK (precio_venta  >= 0),
    stock         INTEGER       NOT NULL DEFAULT 0 CHECK (stock >= 0),
    stock_minimo  INTEGER       NOT NULL DEFAULT 5 CHECK (stock_minimo >= 0),
    activo        BOOLEAN       NOT NULL DEFAULT TRUE,
    creado_en     TIMESTAMPTZ   NOT NULL DEFAULT now(),
    actualizado_en TIMESTAMPTZ  NOT NULL DEFAULT now()
);

CREATE INDEX idx_productos_categoria ON productos(categoria_id);
CREATE INDEX idx_productos_proveedor ON productos(proveedor_id);
CREATE INDEX idx_productos_nombre    ON productos(lower(nombre));

-- ------------------------------------------------------------
--  Movimientos de inventario (entradas / salidas)
-- ------------------------------------------------------------
CREATE TABLE movimientos (
    id          SERIAL PRIMARY KEY,
    producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
    tipo        VARCHAR(10) NOT NULL CHECK (tipo IN ('entrada', 'salida')),
    cantidad    INTEGER NOT NULL CHECK (cantidad > 0),
    motivo      VARCHAR(200),
    usuario_id  INTEGER REFERENCES usuarios(id) ON DELETE SET NULL,
    creado_en   TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_movimientos_producto ON movimientos(producto_id);
CREATE INDEX idx_movimientos_fecha    ON movimientos(creado_en DESC);

-- ============================================================
--  Datos de ejemplo
-- ============================================================

-- Contraseñas: admin@zapateria.com / admin123  ·  vendedor@zapateria.com / vendedor123
INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
('Gabriela Hernández', 'admin@zapateria.com',
 '$2y$10$Ykn2u65djtDWYKOyO6.taeOZdsArS.QIrkQ8mR0Q2eil0vZ8BkKj.', 'admin'),
('Luis Martínez', 'vendedor@zapateria.com',
 '$2y$10$9KZNOp9u85EVxELe2S27q./cFQzFAwrLqd8NM5pCGI0gY4qE8tbCu', 'vendedor');

INSERT INTO categorias (nombre, descripcion) VALUES
('Caballero',  'Calzado para hombre'),
('Dama',       'Calzado para mujer'),
('Niños',      'Calzado infantil y juvenil'),
('Deportivo',  'Tenis y calzado para actividad física'),
('Casual',     'Calzado de uso diario'),
('Formal',     'Zapatos de vestir'),
('Botas',      'Botas y botines'),
('Sandalias',  'Sandalias y chanclas');

INSERT INTO proveedores (nombre, contacto, telefono, email, direccion) VALUES
('Distribuidora Calzado del Norte', 'Laura Méndez',  '818-123-4567', 'ventas@calzadonorte.mx', 'Av. Constitución 1450, Monterrey, N.L.'),
('Pieles y Textiles del Bajío',     'Jorge Ramírez', '477-555-0198', 'jramirez@pielesbajio.mx', 'Blvd. Industrial 220, León, Gto.'),
('Importadora Sneaker MX',          'Mariana Cruz',  '55-8888-2211', 'contacto@sneakermx.com', 'Av. Insurgentes Sur 800, CDMX');

INSERT INTO productos
(codigo, nombre, descripcion, categoria_id, proveedor_id, marca, talla, color, precio_compra, precio_venta, stock, stock_minimo) VALUES
('ZP-001', 'Nike Air Zoom Pegasus 40', 'Tenis para correr con amortiguación Air Zoom.', 4, 3, 'Nike',     '27',   'Negro',      1450.00, 2199.00, 18, 5),
('ZP-002', 'Adidas Ultraboost Light',  'Tenis de running con retorno de energía.',      4, 3, 'Adidas',   '26.5', 'Blanco',     1600.00, 2399.00, 12, 5),
('ZP-003', 'Puma Suede Classic',       'Clásico de gamuza, uso diario.',                5, 3, 'Puma',     '27',   'Azul marino', 700.00, 1299.00, 25, 6),
('ZP-004', 'Reebok Classic Leather',   'Tenis retro de piel.',                          5, 3, 'Reebok',   '26',   'Blanco',      750.00, 1349.00,  9, 5),
('ZP-005', 'Flexi Nuvia',              'Zapato casual de dama, suela ligera.',          2, 1, 'Flexi',    '24',   'Beige',       480.00,  899.00, 22, 6),
('ZP-006', 'Andrea Milano',            'Zapato formal de tacón medio.',                 6, 1, 'Andrea',   '23.5', 'Negro',       620.00, 1150.00,  7, 4),
('ZP-007', 'Cklass Rosetta',           'Zapato de vestir con detalle metálico.',        2, 1, 'Cklass',   '24.5', 'Vino',        390.00,  749.00, 30, 8),
('ZP-008', 'Skechers Go Walk 6',       'Tenis ultraligero para caminar.',               4, 3, 'Skechers', '27',   'Gris',        690.00, 1249.00,  4, 5),
('ZP-009', 'CAT Second Shift',         'Bota de trabajo con casquillo de acero.',       7, 2, 'CAT',      '28',   'Café',       1100.00, 1899.00, 11, 4),
('ZP-010', 'Dr. Martens 1460',         'Bota icónica de piel, suela AirWair.',          7, 2, 'Dr. Martens', '27', 'Negro',     1900.00, 3299.00,  3, 4),
('ZP-011', 'Crocs Classic Clog',       'Sueco de espuma Croslite, unisex.',             8, 2, 'Crocs',    '25',   'Verde',       350.00,  699.00, 40, 10),
('ZP-012', 'Havaianas Slim',           'Sandalia de dedo, suela antideslizante.',       8, 2, 'Havaianas','23',   'Rosa',        180.00,  349.00, 55, 12),
('ZP-013', 'Nike Air Force 1',         'Tenis clásico de piel, edición blanca.',        5, 3, 'Nike',     '26',   'Blanco',     1300.00, 2099.00, 14, 5),
('ZP-014', 'Adidas Runfalcon 3',       'Tenis de entrenamiento versátil.',              4, 3, 'Adidas',   '26.5', 'Azul',        620.00, 1099.00, 20, 6),
('ZP-015', 'Andrea Escolar Niña',      'Zapato escolar con velcro.',                    3, 1, 'Andrea',   '21',   'Negro',       280.00,  549.00, 16, 6),
('ZP-016', 'Bambi Dino Kids',          'Tenis infantil con luces LED.',                 3, 1, 'Bambi',    '20',   'Verde',       200.00,  399.00, 24, 8),
('ZP-017', 'Wolverine Crossfire',      'Bota industrial resistente al agua.',           7, 2, 'Wolverine','28',   'Café',       1350.00, 2299.00,  6, 3),
('ZP-018', 'Flexi Aldo',               'Mocasín de piel para caballero.',               6, 1, 'Flexi',    '26',   'Café',        590.00, 1099.00,  8, 4),
('ZP-019', 'Puma RS-X',                'Tenis chunky con diseño retro futurista.',      5, 3, 'Puma',     '27',   'Multicolor',  900.00, 1599.00,  2, 5),
('ZP-020', 'Skechers D''Lites',        'Tenis plataforma de dama.',                     2, 3, 'Skechers', '24',   'Blanco',      780.00, 1399.00, 13, 5),
('ZP-021', 'Reebok Nano X3',           'Tenis de entrenamiento funcional.',             4, 3, 'Reebok',   '27.5', 'Negro',      1150.00, 1999.00, 10, 4),
('ZP-022', 'Cklass Sandalia Verano',   'Sandalia de tiras con brillo.',                 8, 1, 'Cklass',   '24',   'Dorado',      190.00,  399.00, 35, 10),
('ZP-023', 'Andrea Botines',           'Botín de piel con cierre lateral.',             7, 1, 'Andrea',   '24.5', 'Negro',       650.00, 1199.00,  5, 4),
('ZP-024', 'Crocs Baya Kids',          'Sueco infantil ligero y resistente.',            3, 2, 'Crocs',    '20',   'Azul',        240.00,  449.00,  0, 6),
('ZP-025', 'Nike Revolution 7',        'Tenis de running para principiantes.',          4, 3, 'Nike',     '25.5', 'Rosa',        680.00, 1199.00, 17, 5);

INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id, creado_en) VALUES
( 1, 'entrada', 20, 'Inventario inicial',            1, now() - interval '20 days'),
( 2, 'entrada', 15, 'Inventario inicial',            1, now() - interval '20 days'),
( 1, 'salida',   2, 'Venta mostrador',               2, now() - interval '12 days'),
( 8, 'salida',   3, 'Venta mostrador',               2, now() - interval '9 days'),
( 5, 'entrada', 10, 'Reposición proveedor',          1, now() - interval '7 days'),
(19, 'salida',   4, 'Venta mostrador',               2, now() - interval '5 days'),
(11, 'entrada', 25, 'Reposición proveedor',          1, now() - interval '4 days'),
(13, 'salida',   1, 'Venta mostrador',               2, now() - interval '3 days'),
(24, 'salida',   6, 'Venta mostrador',               2, now() - interval '2 days'),
(10, 'salida',   2, 'Venta mostrador',               2, now() - interval '1 day'),
( 3, 'entrada',  5, 'Reposición proveedor',          1, now() - interval '6 hours'),
( 6, 'salida',   1, 'Venta mostrador',               2, now() - interval '2 hours');

COMMIT;
