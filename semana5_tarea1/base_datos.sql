-- Semana 5: entidad Estudiantes
-- Importar este archivo desde phpMyAdmin (MAMP)
CREATE DATABASE IF NOT EXISTS sexto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sexto;

CREATE TABLE IF NOT EXISTS estudiantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  cedula VARCHAR(10) NOT NULL UNIQUE,
  correo VARCHAR(150) NOT NULL,
  carrera VARCHAR(100) NOT NULL,
  semestre TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Los registros deben ingresarse a través del formulario Angular.
