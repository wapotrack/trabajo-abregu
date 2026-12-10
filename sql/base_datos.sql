CREATE DATABASE IF NOT EXISTS tecnoarte CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tecnoarte;

CREATE TABLE IF NOT EXISTS alumnos (
  id_alumno INT AUTO_INCREMENT PRIMARY KEY,
  num_registro INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  edad INT NOT NULL,
  dni VARCHAR(8) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  clave VARCHAR(100) NOT NULL,
  curso VARCHAR(40) NOT NULL,
  fecha_registro DATETIME NOT NULL
);

INSERT INTO alumnos (num_registro, nombre, correo, edad, dni, telefono, clave, curso, fecha_registro) VALUES
(1, 'Lucas Fernandez', 'lucas.fernandez@correo.com', 17, '45123456', '1145678901', 'Lucas#2026', 'PHP', '2026-04-15 10:20:00'),
(2, 'Valentina Gomez', 'valen.gomez@correo.com', 16, '46234567', '1156789012', 'Valen@2026', 'Python', '2026-04-18 14:35:00'),
(3, 'Mateo Rodriguez', 'mateo.rod@correo.com', 18, '44345678', '1167890123', 'Mateo!2026', 'HTML', '2026-05-02 09:10:00');
