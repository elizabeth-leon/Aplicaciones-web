-- Añade el estado activo sin eliminar ningún cliente ni ninguna orden.
USE restaurante;
SET @existe = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Clientes' AND COLUMN_NAME = 'activo');
SET @consulta = IF(@existe=0, 'ALTER TABLE Clientes ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1', 'SELECT 1');
PREPARE migracion FROM @consulta;
EXECUTE migracion;
DEALLOCATE PREPARE migracion;
