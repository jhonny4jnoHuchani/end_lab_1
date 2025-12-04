-- Base de datos: bdagenda
CREATE DATABASE IF NOT EXISTS bdagenda;
USE bdagenda;

-- Tabla persona
CREATE TABLE persona (
    idpersona INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    paterno VARCHAR(50) NOT NULL,
    materno VARCHAR(50) NOT NULL,
    fechanacimiento DATE NOT NULL
);

-- Tabla agendacion
CREATE TABLE agendacion (
    idagendacion INT PRIMARY KEY AUTO_INCREMENT,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    actividad TEXT NOT NULL,
    completado BOOLEAN DEFAULT FALSE,
    idpersona INT,
    FOREIGN KEY (idpersona) REFERENCES persona(idpersona)
);

-- Datos de ejemplo
INSERT INTO persona (nombre, paterno, materno, fechanacimiento) VALUES
('Juan', 'Pérez', 'Gómez', '1990-05-15'),
('María', 'López', 'Fernández', '1985-08-22'),
('Carlos', 'García', 'Rodríguez', '1995-03-10');

INSERT INTO agendacion (fecha, hora, actividad, completado, idpersona) VALUES
('2024-12-10', '09:00:00', 'Reunión de equipo', TRUE, 1),
('2024-12-11', '14:30:00', 'Presentación de proyecto', FALSE, 2),
('2024-12-12', '11:00:00', 'Entrevista de trabajo', FALSE, 3);