# Changelog — Algeri Coffee

## [2.0.0] - Consolidación y Hardening (Portafolio)
- **Unificación de módulos SENA 2023:** Integración de la base principal (`AlgeriCoffee-main`) con el módulo e-commerce (`carrito`), autenticación (`login`) y reporte de ventas.
- **Corrección de bugs heredados:**
  - Reparadas las rutas rotas de imágenes (`imagenes/slide*.jpg` ➔ `assets/img/productos/...`).
  - Corregido el carrusel vacío en `index.php` (anteriormente consultaba `id >= 16` inexistentes en la BD).
  - Solucionado el fallo de inserción en `cargar.php` (antes enviaba cadenas vacías a `valProducto INT NOT NULL` e imprimía HTML antes de `header('Location')`).
  - Corregida la inicialización de variables en `carrito.php` para compatibilidad con PHP 8.3 y la consolidación de productos duplicados en sesión.
  - Corregida la codificación de parámetros del enlace `wa.me` con `rawurlencode()`.
- **Arquitectura y Seguridad:**
  - Conexión PDO unificada con sentencias preparadas (soporte MySQL 8/MariaDB y SQLite portable).
  - Protección CSRF, campos Honeypot invisibles, rate limit de sesión, escape XSS y contraseñas bcrypt (`password_hash`).
  - Validación de precios directamente en servidor al agregar al carrito y al confirmar pedidos en transacción PDO.

## [1.0.0] - Línea base SENA (Mayo – Agosto 2023)
- Maqueta inicial HTML + Bootstrap 5.2.1 (`proyecto ALGERICOFFE`).
- Migración inicial a PHP + MySQLi (`algeri`), catálogo dinámico (`AlgeriCoffee-main`) y módulo independiente de carrito PDO (`carrito`).
