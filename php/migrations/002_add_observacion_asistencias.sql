-- Migración: agregar columna observacion a asistencias
ALTER TABLE `asistencias` 
  ADD COLUMN `observacion` TEXT NULL AFTER `photo_path`;
