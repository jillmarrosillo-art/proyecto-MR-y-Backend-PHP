CREATE DATABASE IF NOT EXISTS universidad_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE universidad_db;

CREATE TABLE IF NOT EXISTS carreras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    codigo_carrera VARCHAR(10) NOT NULL UNIQUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    carrera_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

INSERT INTO carreras (nombre, codigo_carrera) VALUES 
('Ingeniería de Sistemas', 'ING-SIS'),
('Administración de Empresas', 'ADM-EMP'),
('Diseño Gráfico', 'DIS-GRA'),
('Contaduría Pública', 'CON-PUB');

FOREIGN KEY (carrera_id) REFERENCES carreras(id) 
    ON DELETE RESTRICT 
    ON UPDATE CASCADE
) ENGINE=InnoDB;