-- =====================================================================
-- PetCare Pro - Creación de bases de datos y usuario dedicado (MySQL 8.4)
-- Ejecutar UNA sola vez como administrador (root):
--   mysql -u root -p < database\sql\crear_bd.sql
--
-- IF NOT EXISTS garantiza que NO se sobrescriban bases de datos existentes.
-- Las TABLAS no se crean aquí: las genera Laravel con las migraciones.
-- =====================================================================

-- Base de datos principal de la aplicación
CREATE DATABASE IF NOT EXISTS petcare_pro
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Base de datos EXCLUSIVA para las pruebas automatizadas (php artisan test)
CREATE DATABASE IF NOT EXISTS petcare_pro_test
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Usuario dedicado: la aplicación nunca se conecta como root.
-- IMPORTANTE: cambia 'CambiaEstaContrasena_2026!' por una contraseña propia
-- y escribe la misma en DB_PASSWORD del archivo .env (entre comillas).
CREATE USER IF NOT EXISTS 'petcare_user'@'localhost'
  IDENTIFIED BY 'CambiaEstaContrasena_2026!';

-- Privilegios únicamente sobre las dos bases de datos del proyecto
GRANT ALL PRIVILEGES ON petcare_pro.*      TO 'petcare_user'@'localhost';
GRANT ALL PRIVILEGES ON petcare_pro_test.* TO 'petcare_user'@'localhost';
FLUSH PRIVILEGES;

SHOW DATABASES LIKE 'petcare_pro%';
