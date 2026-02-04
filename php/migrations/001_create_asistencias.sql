-- Migración: Crear tabla `asistencias`
-- Ajusta el nombre del esquema si es diferente
CREATE TABLE IF NOT EXISTS `asistencias` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `tipo` ENUM('in','out') NOT NULL DEFAULT 'in',
  `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `photo_path` VARCHAR(255) DEFAULT NULL,
  `lat` DECIMAL(10,7) DEFAULT NULL,
  `lng` DECIMAL(10,7) DEFAULT NULL,
  `device_info` VARCHAR(255) DEFAULT NULL,
  `observacion` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Si quieres añadir la clave foránea a `usuarios(id)` descomenta y ajusta según tu esquema:
-- ALTER TABLE `asistencias` ADD CONSTRAINT `fk_asistencias_usuarios` FOREIGN KEY (`user_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE ON UPDATE CASCADE;
