# Venta Pesada — Catálogo comercial (PHP + MySQL + Bootstrap 5)

Aplicación web modular para comercializar equipo pesado sin checkout en línea: catálogo, detalle, contacto y panel administrativo completo.

## Requisitos

- PHP 8.1 o superior (extensiones `pdo_mysql`, `fileinfo`, `json`).
- MySQL 5.7+ / MariaDB 10.3+.
- Apache con `mod_rewrite` **o** servidor que enrute todas las peticiones a `public/index.php`.

## Instalación en XAMPP (Windows)

1. **Copiar el proyecto** en `htdocs` (por ejemplo `c:\xampp2\htdocs\venta_pesada`).

2. **Crear la base de datos** desde phpMyAdmin o consola:

   ```sql
   CREATE DATABASE venta_pesada CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Importar el esquema y datos demo**:

   - Archivo: `database/schema.sql`

4. **Configurar acceso MySQL** (si no usa root sin clave):

   - Editar `app/config/database.php` (`host`, `database`, `username`, `password`).

5. **Document root del virtual host o acceso por carpeta**:

   - **Recomendado:** apunte el document root del sitio a la carpeta `public/`.
   - Si accede como `http://localhost/venta_pesada/public/`, debe existir y activarse `mod_rewrite`; el `.htaccess` en `public` enruta al front controller.

6. **Permisos de escritura** (subida de imágenes):

   - Asegúrese de que PHP pueda escribir en `public/uploads/products` y `public/uploads/site` (en Windows suele funcionar sin cambios).

## Acceso administrativo

- URL: `http://localhost/venta_pesada/public/admin/login` (ajuste la ruta según su entorno).
- **Usuario:** `admin`
- **Contraseña:** `Admin123!`

Cambie la contraseña en producción (phpMyAdmin: genere un hash con `password_hash` en PHP y actualice `usuarios_admin.password_hash`).

## Estructura principal

- `public/` — Front controller (`index.php`), assets y subidas públicas.
- `app/` — Bootstrap, configuración, núcleo (router, PDO, subidas), modelos, controladores y vistas.
- `database/schema.sql` — Tablas + datos demo.

## WhatsApp flotante

Se configura en **Admin → Configuración**: número (solo dígitos, incluido código de país) y mensaje predefinido.

## Notas de seguridad

- Contraseñas con `password_hash` / `password_verify`.
- Consultas con **PDO** preparadas.
- Protección CSRF en formularios POST administrativos y contacto.
- Subida de imágenes validada por MIME/tamaño (ver `app/config/app.php`).

## Licencia

Proyecto de ejemplo para uso interno del negocio; adapte términos legales y políticas según su jurisdicción.
