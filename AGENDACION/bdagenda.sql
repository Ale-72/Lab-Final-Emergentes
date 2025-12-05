-- Crear base de datos
CREATE DATABASE IF NOT EXISTS bdagenda;
USE bdagenda;

-- ============================================
-- TABLA: persona
-- ============================================
CREATE TABLE persona (
    idpersona INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(40) NOT NULL,
    paterno VARCHAR(35) NOT NULL,
    materno VARCHAR(35) NOT NULL,
    fechanacimiento DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATOS DE PRUEBA: persona
-- ============================================
INSERT INTO persona (idpersona, nombre, paterno, materno, fechanacimiento) VALUES
(1, 'Alexander', 'Troche', 'Mamani', '2004-12-04'),
(2, 'María', 'López', 'Martínez', '1985-08-22'),
(3, 'Carlos', 'Rodríguez', 'Sánchez', '1992-12-10'),
(4, 'Ana', 'Fernández', 'Torres', '1988-03-28');

-- ============================================
-- TABLA: agendacion
-- ============================================
CREATE TABLE agendacion (
    idagendacion INT PRIMARY KEY AUTO_INCREMENT,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    actividad VARCHAR(200) NOT NULL,
    completado TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATOS DE PRUEBA: agendacion
-- ============================================
INSERT INTO agendacion (idagendacion, fecha, hora, actividad, completado) VALUES
(1, '2024-12-05', '09:00:00', 'Reunion de equipo', 0),
(2, '2024-12-05', '14:30:00', 'Revision de proyecto', 0),
(3, '2024-12-06', '10:00:00', 'Capacitacion tecnica', 0),
(4, '2024-12-07', '16:00:00', 'Entrevista con cliente', 0),
(5, '2024-12-04', '11:00:00', 'Presentacion de resultados', 1),
(6, '2024-12-08', '08:30:00', 'Planificacion mensual', 0);
