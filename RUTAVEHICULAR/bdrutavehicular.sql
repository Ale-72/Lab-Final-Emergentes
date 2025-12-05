-- Crear base de datos
CREATE DATABASE IF NOT EXISTS bdrutavehicular;
USE bdrutavehicular;

-- ============================================
-- TABLA: chofer
-- ============================================
CREATE TABLE chofer (
    idchofer INT PRIMARY KEY AUTO_INCREMENT,
    nombrecompleto VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLA: vehiculo
-- ============================================
CREATE TABLE vehiculo (
    idvehiculo INT PRIMARY KEY AUTO_INCREMENT,
    placa VARCHAR(15) NOT NULL UNIQUE,
    color VARCHAR(30) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    tipo VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLA: parada
-- ============================================
CREATE TABLE parada (
    idparada INT PRIMARY KEY AUTO_INCREMENT,
    puntoparada VARCHAR(100) NOT NULL,
    descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLA: recorrido
-- ============================================
CREATE TABLE recorrido (
    idrecorrido INT PRIMARY KEY AUTO_INCREMENT,
    idchofer INT NOT NULL,
    idvehiculo INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    idparada INT NOT NULL,
    FOREIGN KEY (idchofer) REFERENCES chofer(idchofer),
    FOREIGN KEY (idvehiculo) REFERENCES vehiculo(idvehiculo),
    FOREIGN KEY (idparada) REFERENCES parada(idparada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATOS DE PRUEBA: chofer
-- ============================================
INSERT INTO chofer (idchofer, nombrecompleto) VALUES
(1, 'Alexander Troche Mamani'),
(2, 'Jhon Huanca Torrez'),
(3, 'Jose Luis Ramirez'),
(4, 'Ana Patricia Torres'),
(5, 'Roberto Carlos Vega');

-- ============================================
-- DATOS DE PRUEBA: vehiculo
-- ============================================
INSERT INTO vehiculo (idvehiculo, placa, color, modelo, tipo) VALUES
(1, 'ABC-1234', 'Blanco', 'Mercedes-Benz Sprinter 2020', 'Bus'),
(2, 'XYZ-5678', 'Azul', 'Toyota Hiace 2019', 'Micro'),
(3, 'DEF-9012', 'Rojo', 'Toyota Corolla 2021', 'Taxi'),
(4, 'GHI-3456', 'Negro', 'Nissan Urvan 2018', 'Micro'),
(5, 'JKL-7890', 'Gris', 'Chevrolet N300 2022', 'Bus'),
(6, 'MNO-2468', 'Amarillo', 'Hyundai Accent 2020', 'Taxi');

-- ============================================
-- DATOS DE PRUEBA: parada
-- ============================================
INSERT INTO parada (idparada, puntoparada, descripcion) VALUES
(1, 'Plaza Principal', 'Parada central frente a la plaza 14 de Septiembre'),
(2, 'Terminal de Buses', 'Estación principal de buses interprovinciales'),
(3, 'Mercado Central', 'Parada cerca del mercado central de la ciudad'),
(4, 'Universidad Mayor', 'Parada frente al campus universitario principal'),
(5, 'Hospital Regional', 'Parada del hospital regional de la zona'),
(6, 'Aeropuerto', 'Parada en la terminal aérea internacional'),
(7, 'Zona Industrial', 'Parada en el parque industrial norte'),
(8, 'Centro Comercial', 'Parada del centro comercial Mega Center');

-- ============================================
-- DATOS DE PRUEBA: recorrido
-- ============================================
INSERT INTO recorrido (idrecorrido, idchofer, idvehiculo, fecha, hora, idparada) VALUES
(1, 1, 1, '2024-12-04', '08:30:00', 1),
(2, 1, 1, '2024-12-04', '09:15:00', 2),
(3, 2, 3, '2024-12-04', '10:00:00', 3),
(4, 3, 5, '2024-12-04', '10:45:00', 4),
(5, 2, 3, '2024-12-04', '11:30:00', 5),
(6, 4, 2, '2024-12-04', '13:00:00', 6),
(7, 5, 4, '2024-12-04', '14:30:00', 7),
(8, 3, 5, '2024-12-04', '15:15:00', 8),
(9, 1, 1, '2024-12-05', '08:00:00', 1),
(10, 4, 6, '2024-12-05', '09:30:00', 3);
