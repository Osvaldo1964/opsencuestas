<?php

// Datos de Conexión a DB
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Cambiar por tu usuario MySQL
define('DB_PASS', '');             // Cambiar por tu contraseña MySQL
define('DB_NAME', 'opsencuestas_db');

// JWT Config
define('JWT_SECRET', 'CAMBIAR_POR_UNA_CLAVE_SECRETA_SEGURA');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 3600); // 1 hora de expiración para el token
