CREATE TABLE IF NOT EXISTS asignaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    curso VARCHAR(50) NOT NULL,
    horas INT NOT NULL
);

INSERT INTO asignaturas (nombre, curso, horas) VALUES
('Entornos de Desarrollo', '1º DAW/DAM', 96),
('Bases de Datos', '1º DAW/DAM', 192),
('Despliegue de Aplicaciones Web', '2º DAW', 63),
('Desarrollo Web en Entorno Servidor', '2º DAW', 147),
('Acceso a Datos', '2º DAM', 120);
