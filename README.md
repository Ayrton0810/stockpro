# StockPro - Sistema de Inventario y Punto de Venta (POS)

StockPro es un sistema web de gestión de inventarios y punto de venta para pequeños y medianos comercios, con un modelo de suscripción (SaaS) y control de acceso por roles.

---

## Tecnologías

* **Backend:** Laravel 12 (PHP >= 8.2)
* **Base de datos:** MySQL / MariaDB
* **Frontend:** Blade, Alpine.js, Tailwind CSS, Vite
* **Pruebas:** PHPUnit

---

## Roles

| Rol | Quién es | Acceso |
|---|---|---|
| `superadmin` | Dueño de la plataforma | Todo, y es el único que aprueba o rechaza pagos de suscripción (`/admin/payments`). |
| `owner` | Dueño / administrador de un negocio | Dashboard, inventario, productos, ventas, reportes, usuarios, configuración, POS y renovación de suscripción. |
| `cashier` | Cajero | Solo el POS. |

Los cajeros dependen de la suscripción del dueño del negocio.

---

## Características

* **POS:** ventas transaccionales con bloqueo de stock, cambio, correlativo `V-000001` y ticket en PDF.
* **Inventario:** movimientos de entrada, salida y ajuste con trazabilidad (stock anterior, nuevo y usuario).
* **Catálogo:** productos (costo y precio de venta por separado, atributos dinámicos), categorías y proveedores.
* **Administración:** dashboard con KPIs, historial de ventas, reportes en Excel y PDF, gestión de usuarios.
* **SaaS:** landing comercial, registro con prueba gratuita de 14 días, planes con límite de cajeros, reporte de pago manual y aprobación del superadmin, asistente de configuración inicial.

Los planes (nombres, precios y límites) están en `config/plans.php`.

---

## Instalación local

```bash
git clone https://github.com/Ayrton0810/stockpro.git
cd stockpro

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Configura la conexión a la base de datos en `.env` y luego:

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

En `local` el seeder crea un superadmin de demostración: `admin@admin.com` / `12345678`
(puedes cambiar la contraseña con `SEED_ADMIN_PASSWORD` en `.env`). **Estas credenciales no se crean fuera de local/testing.**

### Crear el superadmin en otros entornos

```bash
php artisan stockpro:create-superadmin
```

Te pedirá nombre, correo y una contraseña de al menos 12 caracteres.

---

## Pruebas

```bash
php artisan test
```

---

## Despliegue a producción

1. Copia `.env.production.example` a `.env` en el servidor y completa los valores.
   Debe quedar `APP_ENV=production` y `APP_DEBUG=false`. **Nunca subas el `.env` a Git.**
2. Sirve la aplicación solo por HTTPS (con `SESSION_SECURE_COOKIE=true`).
3. Ejecuta `composer install --no-dev --optimize-autoloader`, `npm run build` y `php artisan migrate --force`.
4. Crea el superadmin con `php artisan stockpro:create-superadmin`.
5. Programa el cron que ejecuta las tareas diarias (vencimiento de suscripciones):

```
* * * * * cd /ruta/a/stockpro && php artisan schedule:run >> /dev/null 2>&1
```

6. Configura un correo real (`MAIL_*`); hoy los correos solo se escriben en el log.
