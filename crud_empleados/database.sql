-- Crear base de datos
CREATE DATABASE IF NOT EXISTS mindfultrack;
USE mindfultrack;

-- Crear tabla empleados
CREATE TABLE IF NOT EXISTS empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    cargo VARCHAR(50),
    salario DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar algunos datos de ejemplo
INSERT INTO empleados (nombre, email, telefono, cargo, salario)
VALUES
('Mariana López', 'mariana.lopez@aerobicos.com', 'Instructora de Zumba', 2500000),
('Carlos Ramírez', 'carlos.ramirez@aerobicos.com', 'Entrenador Personal', 2800000),
('Lucía Torres', 'lucia.torres@aerobicos.com', 'Instructora de Spinning', 2400000),
('Jorge González', 'jorge.gonzalez@aerobicos.com', 'Nutricionista', 3200000),
('Paula Fernández', 'paula.fernandez@aerobicos.com', 'Recepcionista', 1500000),
('Andrés Castillo', 'andres.castillo@aerobicos.com', 'Entrenador Funcional', 2700000),
('Valeria Ríos', 'valeria.rios@aerobicos.com', 'Instructora de Yoga', 2600000),
('Fernando Martínez', 'fernando.martinez@aerobicos.com', 'Fisioterapeuta', 3500000),
('Camila Duarte', 'camila.duarte@aerobicos.com', 'Community Manager', 1800000),
('Santiago Pérez', 'santiago.perez@aerobicos.com', 'Administrador', 4000000);