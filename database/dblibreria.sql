-- Esquema provisional para pruebas. No es el SQL oficial del docente.
-- Selecciona primero la base de datos dblibreria (o la base remota asignada).
-- No elimina tablas ni datos preexistentes. Importar en una base nueva.
CREATE TABLE IF NOT EXISTS publicadores (
  id_pub VARCHAR(4) PRIMARY KEY,
  nombre_pub VARCHAR(40) NOT NULL,
  ciudad VARCHAR(20) NOT NULL DEFAULT '',
  estado VARCHAR(20) NOT NULL DEFAULT '',
  pais VARCHAR(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS tiendas (
  id_tienda VARCHAR(4) PRIMARY KEY,
  nombre_tienda VARCHAR(40) NOT NULL,
  direcc_tienda VARCHAR(40) NOT NULL DEFAULT '',
  ciudad VARCHAR(20) NOT NULL DEFAULT '',
  estado VARCHAR(20) NOT NULL DEFAULT '',
  pais VARCHAR(30) NOT NULL DEFAULT '',
  cod_postal VARCHAR(10) NOT NULL DEFAULT '',
  terminos VARCHAR(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS titulos (
  id_titulo VARCHAR(6) PRIMARY KEY,
  titulo VARCHAR(80) NOT NULL,
  tipo VARCHAR(20) NOT NULL,
  id_pub VARCHAR(4) NOT NULL,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  avance DECIMAL(10,2) NOT NULL DEFAULT 0,
  total_ventas INT UNSIGNED NOT NULL DEFAULT 0,
  notas VARCHAR(200) NOT NULL DEFAULT '',
  fecha_pub DATE NOT NULL,
  contrato TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_titulo_publicador FOREIGN KEY (id_pub) REFERENCES publicadores(id_pub) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT ck_precio CHECK (precio >= 0),
  CONSTRAINT ck_avance CHECK (avance >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Registros de demostración ficticios, únicamente para una base de pruebas nueva.
INSERT IGNORE INTO publicadores (id_pub,nombre_pub,ciudad,pais) VALUES
('P001','Editorial Horizonte','Santo Domingo','República Dominicana'),('P002','Ediciones del Caribe','Santiago','República Dominicana'),('P003','Editorial Punto y Letra','Santo Domingo','República Dominicana');
INSERT IGNORE INTO tiendas (id_tienda,nombre_tienda,direcc_tienda,ciudad,estado,pais,cod_postal,terminos) VALUES
('T001','Librería Central','Av. Principal','Santo Domingo','Distrito Nacional','República Dominicana','10101','Contado'),('T002','Lecturas del Cibao','Calle del Sol','Santiago','Santiago','República Dominicana','51000','30 días');
INSERT IGNORE INTO titulos (id_titulo,titulo,tipo,id_pub,precio,avance,total_ventas,notas,fecha_pub,contrato) VALUES
('L00001','Introducción a la programación','Tecnología','P001',850,0,12,'Edición de demostración','2025-03-10',1),('L00002','Historias del Caribe','Literatura','P002',650,0,5,'Edición de demostración','2024-08-20',1),('L00003','Fundamentos de bases de datos','Tecnología','P003',950,0,8,'Edición de demostración','2026-01-15',1);
