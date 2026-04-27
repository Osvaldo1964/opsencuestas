# OpsEncuestas

Sistema web para la gestión y digitalización de encuestas de campo, desarrollado con PHP, MySQL y Bootstrap 5.

## 🚀 Características

- **Autenticación JWT** con control de sesiones seguro
- **RBAC** (Control de Acceso Basado en Roles) con matriz de permisos RWUD por módulo
- **Gestión de Encuestas** con DataTable para 20,000+ registros
- **Exportación a Excel (.xlsx)** filtrada por tipo
- **Módulo de Gráficas** con Chart.js (7 tipos de gráfica intercambiables)
- **Módulo de Configuración**: Usuarios, Roles y Permisos
- **Alertas SweetAlert2** en todo el sistema

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
|------|-----------|
| Frontend | HTML5, Bootstrap 5, Vanilla JS, Chart.js, DataTables |
| Backend | PHP 8+ con PDO |
| Autenticación | Firebase JWT |
| Base de Datos | MySQL |
| Excel | SimpleXLSXGen |

## 📁 Estructura

```
opsencuestas/
├── index.html              # Login
├── dashboard.html          # Menú principal
├── config.html             # Configuración (usuarios, roles, permisos)
├── encuestas.html          # Gestión de encuestas
├── reportes.html           # Módulo de reportes
├── graficas.html           # Gráficas interactivas
├── assets/
│   ├── css/styles.css
│   ├── js/app.js
│   └── images/
├── api-encuestas/
│   ├── App/
│   │   ├── Controllers/    # EncuestaController, UserController, etc.
│   │   └── Middleware/     # AuthMiddleware (JWT)
│   ├── Config/
│   │   ├── Database.php
│   │   └── Config.example.php   # Copiar como Config.php
│   └── vendor/             # (no incluido - ejecutar composer install)
└── database.sql            # Estructura de la base de datos
```

## ⚙️ Instalación

1. **Clonar el repositorio** en `htdocs` de XAMPP:
   ```bash
   git clone https://github.com/TU_USUARIO/opsencuestas.git
   ```

2. **Instalar dependencias PHP:**
   ```bash
   cd api-encuestas
   composer install
   ```

3. **Configurar base de datos:**
   - Crear la base de datos `opsencuestas_db` en MySQL
   - Importar `database.sql`
   - Copiar `api-encuestas/Config/Config.example.php` → `Config.php` y ajustar credenciales

4. **Acceder:**
   ```
   http://localhost/opsencuestas/
   ```
   - Usuario: `admin`
   - Contraseña: `admin123`

## 📝 Licencia

MIT
