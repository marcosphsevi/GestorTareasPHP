DROP USER IF EXISTS 'GestorTareas'@'localhost';
CREATE USER IF NOT EXISTS 'GestorTareas'@'localhost' IDENTIFIED BY 'getor.tareas12340!';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE ON GestorTareas.* TO 'GestorTareas'@'localhost';
FLUSH PRIVILEGES;

DROP DATABASE IF EXISTS GestorTareas;
CREATE DATABASE IF NOT EXISTS GestorTareas;
