-- =====================================================================
-- Base de Datos MySQL: VozVioleta · Convivencia y Prevención Escolar
-- Autora: Ximena Sarai De la Torre Rivera
-- Compatible con phpMyAdmin de InfinityFree y servidores locales (XAMPP/Laragon)
-- =====================================================================
-- NOTA PARA INFINITYFREE:
-- Crea primero la base de datos desde tu panel de InfinityFree,
-- selecciónala en phpMyAdmin y luego importa este archivo.
--
-- IMPORTANTE:
-- En InfinityFree, primero crea la base desde el panel y selecciónala en phpMyAdmin.
-- En local, crea una base llamada vozvioleta_db y selecciónala antes de importar.
-- No se usa CREATE DATABASE aquí porque el usuario remoto del hosting normalmente
-- no tiene permisos para crear bases de datos desde un archivo SQL.

CREATE TABLE IF NOT EXISTS encuestas_vozvioleta (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    grado VARCHAR(60) NOT NULL,
    ambiente_escolar VARCHAR(60) NOT NULL,
    frecuencia_bullying VARCHAR(60) NOT NULL,
    tipo_frecuente VARCHAR(80) NOT NULL,
    lugar_frecuente VARCHAR(80) NOT NULL,
    apoyo_preferido VARCHAR(90) NOT NULL,
    comentario TEXT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla independiente para límite de envíos (guarda solo hash SHA-256 y timestamp Unix,
-- sin IP en texto plano ni vínculo con encuestas_vozvioleta para conservar el anonimato).
CREATE TABLE IF NOT EXISTS control_envios_vozvioleta (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip_hash CHAR(64) NOT NULL,
    enviado_ts INT UNSIGNED NOT NULL,
    INDEX idx_ip_ts (ip_hash, enviado_ts)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
