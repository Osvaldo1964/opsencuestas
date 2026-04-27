USE `opsencuestas_db`;

DROP TABLE IF EXISTS `role_permisos`;
DROP TABLE IF EXISTS `permisos`;

CREATE TABLE IF NOT EXISTS `modulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `modulos` (`id`, `nombre`) VALUES
(1, 'Datos Generales'),
(2, 'Usuarios'),
(3, 'Roles'),
(4, 'Permisos'),
(5, 'Digitar Encuesta'),
(6, 'Reportes');

CREATE TABLE IF NOT EXISTS `role_modulo_permisos` (
  `rol_id` int(11) NOT NULL,
  `modulo_id` int(11) NOT NULL,
  `r_read` tinyint(1) default 0,
  `w_write` tinyint(1) default 0,
  `u_update` tinyint(1) default 0,
  `d_delete` tinyint(1) default 0,
  PRIMARY KEY (`rol_id`, `modulo_id`),
  FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Assign to admin (rol=1) full RWUD
INSERT IGNORE INTO `role_modulo_permisos` (rol_id, modulo_id, r_read, w_write, u_update, d_delete)
SELECT 1, id, 1, 1, 1, 1 FROM modulos;
