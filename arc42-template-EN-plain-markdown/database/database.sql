CREATE DATABASE IF NOT EXISTS erp_umb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE erp_umb;

CREATE TABLE IF NOT EXISTS proveedores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  razon_social VARCHAR(150) NOT NULL,
  nit VARCHAR(30) NOT NULL UNIQUE,
  contacto VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telefono VARCHAR(30) NOT NULL,
  direccion VARCHAR(200) NOT NULL,
  ciudad VARCHAR(100) NOT NULL,
  estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  codigo VARCHAR(50) NOT NULL UNIQUE,
  descripcion TEXT NOT NULL,
  categoria VARCHAR(100) NOT NULL,
  precio DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (precio >= 0),
  stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO proveedores (razon_social,nit,contacto,email,telefono,direccion,ciudad,estado) VALUES
('Tecnología Andina S.A.S.','900123456-7','Laura Gómez','laura@tecnologiaandina.test','3005551001','Calle 45 # 12-30','Bucaramanga','Activo'),
('Suministros del Norte S.A.S.','901234567-8','Carlos Pérez','carlos@suministrosnorte.test','3005551002','Carrera 20 # 34-18','Barrancabermeja','Activo'),
('OfiMarket Colombia','902345678-9','Ana Rodríguez','ana@ofimarket.test','3005551003','Calle 10 # 8-22','Bogotá','Inactivo');

INSERT INTO productos (nombre,codigo,descripcion,categoria,precio,stock,estado) VALUES
('Portátil empresarial','PROD-001','Equipo portátil para labores administrativas.','Tecnología',2450000,12,'Activo'),
('Monitor 24 pulgadas','PROD-002','Monitor Full HD para puestos de trabajo.','Tecnología',780000,4,'Activo'),
('Silla ergonómica','PROD-003','Silla de oficina con soporte lumbar.','Mobiliario',620000,18,'Activo'),
('Teclado inalámbrico','PROD-004','Teclado inalámbrico de uso empresarial.','Accesorios',125000,0,'Inactivo');
