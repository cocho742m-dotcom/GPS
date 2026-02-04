-- SQL para crear la tabla de usuarios y un admin inicial.
-- Ejecuta esto en la base de datos que use tu aplicación (por ejemplo desde phpMyAdmin).

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Crear usuario administrador de ejemplo (cambia la contraseña al importar si quieres)
-- La contraseña ejemplo: admin123
-- Genera hash con PHP: echo password_hash('admin123', PASSWORD_DEFAULT);
-- Inserta con el hash resultante. Ejemplo de INSERT (reemplaza el hash):

-- INSERT INTO users (username, password, role) VALUES ('admin', '<AQUI_EL_HASH>', 'admin');
