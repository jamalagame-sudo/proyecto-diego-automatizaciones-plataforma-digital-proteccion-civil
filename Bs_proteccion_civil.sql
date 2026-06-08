CREATE DATABASE proteccion_civil_db;
USE proteccion_civil_db;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(15) UNIQUE NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'Trabajador'
);

CREATE TABLE constancias_trabajo (
    id_constancia INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    fecha_solicitud DATE NOT NULL,
    estado VARCHAR(20) DEFAULT 'Pendiente',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE solicitudes_vacaciones (
    id_vacaciones INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    dias_calculados INT NOT NULL,
    estado VARCHAR(20) DEFAULT 'En revisión',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

INSERT INTO usuarios (cedula, nombre_completo, password, rol) 
VALUES ('12345678', 'Usuario de Prueba', 'password123', 'RRHH');