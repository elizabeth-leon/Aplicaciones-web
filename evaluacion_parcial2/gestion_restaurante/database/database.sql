CREATE DATABASE IF NOT EXISTS restaurante CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurante;

CREATE TABLE IF NOT EXISTS Menus (
    menu_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    disponible BOOLEAN NOT NULL DEFAULT TRUE,
    CHECK (precio >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Clientes (
    cliente_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(25) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Ordenes (
    orden_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT UNSIGNED NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendiente','En preparación','Entregada','Cancelada') NOT NULL DEFAULT 'Pendiente',
    FOREIGN KEY (cliente_id) REFERENCES Clientes(cliente_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS DetallesOrden (
    detalle_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orden_id INT UNSIGNED NOT NULL,
    menu_id INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    UNIQUE (orden_id, menu_id),
    CHECK (cantidad > 0),
    FOREIGN KEY (orden_id) REFERENCES Ordenes(orden_id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES Menus(menu_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Menús y clientes de ejemplo (sin duplicar registros existentes).
INSERT INTO Menus (nombre,descripcion,precio,disponible) SELECT 'Encebollado','Sopa de pescado con yuca y cebolla',3.50,1 WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Encebollado');
INSERT INTO Menus (nombre,descripcion,precio,disponible) SELECT 'Seco de pollo','Pollo guisado, arroz y maduro',4.75,1 WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Seco de pollo');
INSERT INTO Menus (nombre,descripcion,precio,disponible) SELECT 'Locro de papa','Sopa cremosa con queso',3.25,1 WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Locro de papa');
INSERT INTO Menus (nombre,descripcion,precio,disponible) SELECT 'Jugo de mora','Bebida natural',1.50,1 WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Jugo de mora');
INSERT INTO Menus (nombre,descripcion,precio,disponible) SELECT 'Ceviche de camarón','Camarones con tomate, limón y cebolla',6.50,0 WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Ceviche de camarón');

INSERT INTO Menus (nombre,descripcion,precio,disponible)
SELECT 'Yaguarlocro','Sopa tradicional de papa con menudo, aguacate y cebolla',3.00,1
WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Yaguarlocro');
INSERT INTO Menus (nombre,descripcion,precio,disponible)
SELECT 'Churrasco','Carne a la parrilla con arroz, huevo frito y papas',5.00,1
WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Churrasco');
INSERT INTO Menus (nombre,descripcion,precio,disponible)
SELECT 'Fritada','Carne de cerdo dorada con mote, maduro y tostado',4.00,1
WHERE NOT EXISTS (SELECT 1 FROM Menus WHERE nombre='Fritada');

INSERT INTO Clientes (nombre,apellido,email,telefono) SELECT 'Ana','Pérez','ana@example.test','0990000001' WHERE NOT EXISTS (SELECT 1 FROM Clientes WHERE email='ana@example.test');
INSERT INTO Clientes (nombre,apellido,email,telefono) SELECT 'Luis','García','luis@example.test','0990000002' WHERE NOT EXISTS (SELECT 1 FROM Clientes WHERE email='luis@example.test');

-- Añade el estado activo sin eliminar ningún cliente ni ninguna orden.
USE restaurante;
SET @existe = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Clientes' AND COLUMN_NAME = 'activo');
SET @consulta = IF(@existe=0, 'ALTER TABLE Clientes ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1', 'SELECT 1');
PREPARE migracion FROM @consulta;
EXECUTE migracion;
DEALLOCATE PREPARE migracion;
