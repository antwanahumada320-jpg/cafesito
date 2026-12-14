-- Cafesito — Base de datos
-- Hecho por Antwan Ahumada
-- Ejecútalo en phpMyAdmin o MySQL Workbench (con un usuario administrador, ej. root).
-- CAMBIA la contraseña antes de usar esto fuera de tu equipo de desarrollo.

CREATE DATABASE IF NOT EXISTS cafesito
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS cafesito_test
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'cafesito_app'@'localhost' IDENTIFIED BY 'CambiaEstaClave_2026!';

GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP, REFERENCES
  ON cafesito.* TO 'cafesito_app'@'localhost';

GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP, REFERENCES
  ON cafesito_test.* TO 'cafesito_app'@'localhost';

FLUSH PRIVILEGES;
