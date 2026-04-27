CREATE DATABASE IF NOT EXISTS `opsencuestas_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `opsencuestas_db`;

-- Tabla de Configuración General
CREATE TABLE IF NOT EXISTS `configuracion_general` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `llave` varchar(50) NOT NULL,
  `valor` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `llave` (`llave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `configuracion_general` (`llave`, `valor`) VALUES
('nombre_institucion', 'Mi Institución API'),
('telefono', '123456789'),
('nit', '900.123.456-7'),
('direccion', 'Calle Falsa 123');

-- Tabla de Roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Administrador', 'Control total del sistema'),
(2, 'Digitador', 'Solo digitar encuestas');

-- Tabla de Permisos
CREATE TABLE IF NOT EXISTS `permisos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `permisos` (`id`, `nombre`, `descripcion`) VALUES
(1, 'ver_configuracion', 'Acceder al modulo de configuracion'),
(2, 'editar_configuracion', 'Modificar datos basicos'),
(3, 'crear_usuarios', 'Crear nuevos usuarios'),
(4, 'ver_encuestas', 'Ver las encuestas'),
(5, 'digitar_encuestas', 'Crear una nueva encuesta');

-- (Opcional) Tabla Pivote Roles_Permisos 
-- Para este modelo simple, podríamos omitirla o dejarla para un modelo RBAC firme.
CREATE TABLE IF NOT EXISTS `role_permisos` (
    `rol_id` int(11) NOT NULL,
    `permiso_id` int(11) NOT NULL,
    PRIMARY KEY (`rol_id`, `permiso_id`),
    FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Asignar permisos al Admin
INSERT IGNORE INTO `role_permisos` (`rol_id`, `permiso_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 4), (2, 5);

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password para el admin original será "admin123" usando password_hash en PHP.
-- El hash generado abajo es para "admin123": $2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm
INSERT IGNORE INTO `usuarios` (`username`, `password`, `nombre_completo`, `rol_id`, `estado`) VALUES
('admin', '$2y$10$3SZaX4SVODfI9CL.8ICWx.sbUbxBa5m2z92nUvUHacyI4Ey2aZSp2', 'Administrador Sistema', 1, 1);
