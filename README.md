# Algeri Coffee — Plataforma Web E-Commerce & Gestión de Catálogo

Aplicación web desarrollada en **PHP 8 + PDO (MySQL 8 / MariaDB + SQLite portable) + Bootstrap 5.3** para la cafetería y comercializadora **Algeri Coffee** (Algeciras, Huila, Colombia).

Proyecto nacido en el marco de la formación técnica en el **SENA** (mayo–agosto de 2023) y consolidado en una arquitectura modular unificando el sitio web principal (`AlgeriCoffee-main`), el módulo transaccional de carrito (`carrito`), gestión de productos con carga de imágenes, autenticación por roles e informe de ventas imprimible.

---

## Funcionalidades principales

- **Inicio dinámico (`index.php`):** Hero con carrusel de marca y ferias cafeteras del Huila, favoritos de la casa y sección institucional *¿Quiénes somos?*.
- **Carta completa con búsqueda y filtros (`productos.php`):** Listado dinámico desde base de datos con filtro por texto y categoría, y botón directo para agregar cantidades al carrito.
- **Carrito de compras y Checkout WhatsApp (`carrito.php`, `mostrarcarrito.php`):**
  - Validación de precios y existencias directamente en servidor desde la BD (no confía en precios enviados por el cliente).
  - Control de cantidades (incrementar, actualizar, eliminar ítem, vaciar carrito).
  - Registro transaccional del pedido en `pedidos` + `detalle_pedidos` y generación de mensaje formateado hacia WhatsApp.
- **Autenticación por roles (`login.php`, `logout.php`):** Registro de clientes e inicio de sesión con contraseñas cifradas (`password_hash` / `password_verify` en bcrypt) y protección de rutas administrativas.
- **Gestión y subida de productos (`cargar.php`):** Solo para rol Administrador (`rolUser = 1`). Permite crear productos con nombre, precio, categoría, descripción e imagen validada (`getimagesize`, MIME `finfo`, máx. 2 MB) y eliminar productos.
- **Reporte de ventas (`reporte.php`):** Consolidado de pedidos e ingresos con vista lista para impresión / exportación a PDF.

---

## Arquitectura y estructura del proyecto

```text
algeri-coffee/
├── config/app.php               # Configuración centralizada desde variables de entorno (.env)
├── database/
│   ├── algericoffee.sql         # Esquema y semilla oficial para MySQL 8 / MariaDB
│   └── schema.sqlite.sql        # Esquema equivalente SQLite para demo portable sin servidor
├── src/
│   ├── Database.php             # Conexión PDO unificada (MySQL / SQLite)
│   ├── Security.php             # Sesiones, CSRF, Honeypot, escape XSS y rate limiting
│   ├── AuthService.php          # Login, registro y autorización por roles
│   ├── ProductRepository.php    # CRUD y filtros de productos con sentencias preparadas
│   ├── CartService.php          # Carrito en sesión PHP
│   ├── OrderService.php         # Transacciones PDO de pedidos, reporte y link WhatsApp
│   └── UploadService.php        # Validación y guardado seguro de imágenes
├── templates/                   # Header, footer y tarjeta reutilizable de producto
├── assets/                      # CSS propio (assets/css/style.css) e imágenes reales de marca/productos
├── uploads/productos/           # Destino de imágenes subidas desde el panel admin
└── index.php, productos.php, carrito.php, mostrarcarrito.php, cargar.php, login.php, reporte.php
```

---

## Instalación y ejecución local

### Opción 1: Modo instantáneo con PHP integrado (SQLite cero configuración)

Requiere PHP 8.1+ con extensiones `pdo_sqlite`, `gd` y `fileinfo`:

```bash
cp .env.example .env
php -S 127.0.0.1:8088
```

Al abrir `http://127.0.0.1:8088`, la aplicación inicializa automáticamente `database/algericoffee.sqlite` con los 18 productos y usuarios demo.

### Opción 2: XAMPP / WAMP / MySQL 8 / MariaDB

1. Importa [database/algericoffee.sql](database/algericoffee.sql) en phpMyAdmin o mediante CLI:
   ```bash
   mysql -u root -p < database/algericoffee.sql
   ```
2. Copia `.env.example` a `.env` y configura:
   ```env
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=algericoffee
   DB_USER=root
   DB_PASS=
   ```
3. Inicia Apache o `php -S 127.0.0.1:8088`.

### Credenciales demo (entorno de pruebas)

| Rol | Correo | Contraseña |
| :--- | :--- | :--- |
| Administrador | `admin@algericoffee.local` | `AdminAlgeri2023!` |
| Cliente | `cliente@algericoffee.local` | `ClienteAlgeri2023!` |

---

## Flujo de ramas Git

El repositorio sigue la estrategia estricta de 3 ramas:
- `development`: Integración continua de funcionalidades y correcciones.
- `qa`: Validación de calidad y pruebas previas a producción.
- `main`: Versión estable lista para demostración y despliegue.
