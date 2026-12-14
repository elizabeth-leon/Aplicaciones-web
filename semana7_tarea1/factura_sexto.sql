-- Base de datos de practica reconstruida a partir de la API PHP y las capturas.
-- VERSION PARA INSTALACION NUEVA: IVA 15%. No ejecutar sobre una base con registros, pues duplica las inserciones.
-- Los datos son demostrativos; no constituyen la base original del docente.
CREATE DATABASE IF NOT EXISTS factura_sexto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE factura_sexto;

CREATE TABLE IF NOT EXISTS empresas (
 id_empresa INT PRIMARY KEY AUTO_INCREMENT,
 ruc VARCHAR(13) NOT NULL,
 razon_social VARCHAR(150) NOT NULL,
 nombre_comercial VARCHAR(150) NOT NULL,
 direccion_matriz VARCHAR(255),
 telefono VARCHAR(30), correo VARCHAR(120),
 obligado_contabilidad VARCHAR(5) DEFAULT 'SI',
 ambiente VARCHAR(2) DEFAULT '1', tipo_emision VARCHAR(20) DEFAULT 'NORMAL'
);
CREATE TABLE IF NOT EXISTS clientes (
 id_cliente INT PRIMARY KEY AUTO_INCREMENT,
 identificacion VARCHAR(20) NOT NULL,
 razon_social VARCHAR(150) NOT NULL,
 direccion VARCHAR(255), telefono VARCHAR(30), correo VARCHAR(120)
);
CREATE TABLE IF NOT EXISTS impuestos (
 id_impuesto INT PRIMARY KEY AUTO_INCREMENT,
 descripcion VARCHAR(80), porcentaje DECIMAL(5,2) NOT NULL
);
CREATE TABLE IF NOT EXISTS productos (
 id_producto INT PRIMARY KEY AUTO_INCREMENT,
 codigo VARCHAR(30), descripcion VARCHAR(200) NOT NULL,
 precio_unitario DECIMAL(12,2) NOT NULL,
 id_impuesto INT NOT NULL,
 FOREIGN KEY (id_impuesto) REFERENCES impuestos(id_impuesto)
);
CREATE TABLE IF NOT EXISTS formas_pago (
 codigo VARCHAR(5) PRIMARY KEY, descripcion VARCHAR(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS facturas (
 id_factura INT PRIMARY KEY AUTO_INCREMENT,
 id_empresa INT NOT NULL, id_cliente INT NOT NULL,
 establecimiento CHAR(3) NOT NULL,
 punto_emision CHAR(3) NOT NULL,
 secuencial CHAR(9) NOT NULL,
 fecha_emision DATE NOT NULL,
 codigo_documento VARCHAR(5) DEFAULT '01',
 clave_acceso VARCHAR(60) NULL, numero_autorizacion VARCHAR(60) NULL,
 fecha_autorizacion DATETIME NULL,
 subtotal_0 DECIMAL(12,2) DEFAULT 0,
 subtotal_gravado DECIMAL(12,2) DEFAULT 0,
 subtotal DECIMAL(12,2) DEFAULT 0,
 descuento DECIMAL(12,2) DEFAULT 0,
 iva DECIMAL(12,2) DEFAULT 0,
 propina DECIMAL(12,2) DEFAULT 0,
 total DECIMAL(12,2) DEFAULT 0,
 moneda VARCHAR(10) DEFAULT 'DOLAR',
 estado VARCHAR(30) DEFAULT 'EMITIDA',
 FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa),
 FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
);
CREATE TABLE IF NOT EXISTS detalle_factura (
 id_detalle INT PRIMARY KEY AUTO_INCREMENT,
 id_factura INT NOT NULL,
 id_producto INT NOT NULL,
 descripcion VARCHAR(200) NOT NULL,
 cantidad DECIMAL(12,2) NOT NULL,
 precio_unitario DECIMAL(12,2) NOT NULL,
 descuento DECIMAL(12,2) DEFAULT 0,
 porcentaje_iva DECIMAL(5,2) DEFAULT 15,
 subtotal DECIMAL(12,2) NOT NULL,
 valor_iva DECIMAL(12,2) NOT NULL,
 total DECIMAL(12,2) NOT NULL,
 FOREIGN KEY (id_factura) REFERENCES facturas(id_factura),
 FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);
CREATE TABLE IF NOT EXISTS pagos (
 id_pago INT PRIMARY KEY AUTO_INCREMENT,
 id_factura INT NOT NULL,
 codigo_forma_pago VARCHAR(5) NOT NULL,
 valor DECIMAL(12,2) NOT NULL,
 plazo INT DEFAULT 0,
 unidad_tiempo VARCHAR(30) DEFAULT 'DIAS',
 FOREIGN KEY (id_factura) REFERENCES facturas(id_factura),
 FOREIGN KEY (codigo_forma_pago) REFERENCES formas_pago(codigo)
);

INSERT INTO empresas (id_empresa,ruc,razon_social,nombre_comercial,direccion_matriz,telefono,correo,obligado_contabilidad,ambiente,tipo_emision) VALUES
(1,'0000000000000','Comercial Demostración S.A.','TECNO STORE','Av. Cevallos y Mera, Ambato - Ecuador','032 800 000','ventas@tecnostore.example','SI','1','NORMAL');
INSERT INTO clientes (id_cliente,identificacion,razon_social,direccion,telefono,correo) VALUES
(1,'0000000001','Juan Perez','Ambato','0900000001','juan@example.com'),
(2,'9999999999999','CONSUMIDOR FINAL','Ambato','',''),
(3,'0000000002','Ana Martinez','Ambato','',''),
(4,'0000000003','Carlos Torres','Ambato','',''),
(5,'0000000004','Maria Lopez','Ambato','','');
INSERT INTO impuestos (id_impuesto,descripcion,porcentaje) VALUES (1,'IVA 15%',15.00),(2,'IVA 0%',0.00);
INSERT INTO productos (id_producto,codigo,descripcion,precio_unitario,id_impuesto) VALUES
(1,'P001','Laptop Lenovo',650.00,1),
(2,'P002','Mouse inalámbrico',15.00,1),
(3,'P003','Teclado USB',25.00,1),
(4,'P004','Producto de demostración A',49.00,1),
(5,'P005','Producto de demostración B',100.00,1),
(6,'P006','Producto de demostración C',274.00,1),
(7,'P007','Producto de demostración D',195.00,1);
INSERT INTO formas_pago (codigo,descripcion) VALUES ('01','SIN UTILIZACION DEL SISTEMA FINANCIERO'),('19','TARJETA DE CREDITO'),('20','OTROS CON UTILIZACION DEL SISTEMA FINANCIERO');
-- IDs conservados como en el listado mostrado; 2, 4 y 5 no aparecen en la captura.
INSERT INTO facturas (id_factura,id_empresa,id_cliente,establecimiento,punto_emision,secuencial,fecha_emision,subtotal_0,subtotal_gravado,subtotal,descuento,iva,propina,total,estado) VALUES
(1,1,1,'001','001','000000001','2026-12-08',0,705,705,0,105.75,0,810.75,'EMITIDA'),
(3,1,5,'001','001','000000002','2026-12-04',0,195,195,0,29.25,0,224.25,'EMITIDA'),
(5,1,4,'001','001','000000003','2026-12-05',0,274,274,0,41.10,0,315.10,'EMITIDA'),
(6,1,3,'001','001','000000004','2026-12-06',0,100,100,0,15,0,115,'EMITIDA'),
(7,1,2,'001','001','000000005','2026-12-07',0,49,49,0,7.35,0,56.35,'EMITIDA'),
(8,1,1,'001','001','000000006','2026-12-08',0,650,650,0,97.50,0,747.50,'EMITIDA');
INSERT INTO detalle_factura (id_factura,id_producto,descripcion,cantidad,precio_unitario,descuento,porcentaje_iva,subtotal,valor_iva,total) VALUES
(1,1,'Laptop Lenovo',1,650,0,15,650,97.50,747.50),
(1,2,'Mouse inalámbrico',2,15,0,15,30,4.50,34.50),
(1,3,'Teclado USB',1,25,0,15,25,3.75,28.75),
(3,7,'Producto de demostración D',1,195,0,15,195,29.25,224.25),
(5,6,'Producto de demostración C',1,274,0,15,274,41.10,315.10),
(6,5,'Producto de demostración B',1,100,0,15,100,15,115),
(7,4,'Producto de demostración A',1,49,0,15,49,7.35,56.35),
(8,1,'Laptop Lenovo',1,650,0,15,650,97.50,747.50);
INSERT INTO pagos (id_factura,codigo_forma_pago,valor,plazo,unidad_tiempo) VALUES
(1,'01',810.75,0,'DIAS'),(3,'01',224.25,0,'DIAS'),(5,'01',315.10,0,'DIAS'),(6,'01',115,0,'DIAS'),(7,'01',56.35,0,'DIAS'),(8,'01',747.50,0,'DIAS');
