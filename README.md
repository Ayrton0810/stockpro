# StockPro - Sistema de Inventario y Punto de Venta (POS)

StockPro es un sistema web moderno de gestión de inventarios y punto de venta diseñado para optimizar el control de stock, la facturación rápida y la administración comercial de pequeñas y medianas empresas. Consta de una arquitectura multi-rol que delimita de forma estricta el acceso entre administradores y cajeros.

---

## 🛠️ Tecnologías Utilizadas

* **Framework backend:** Laravel 12
* **Base de datos:** MySQL
* **Frontend:** Alpine.js, Tailwind CSS, Laravel Blade
* **Manejo de assets:** Vite
* **Pruebas:** PHPUnit

---

## 🚀 Características Principales

* **Control de Acceso Basado en Roles (RBAC):**
  * **Administrador:** Acceso total a tableros, usuarios, compras, inventario, reportes y configuración general del ticket/empresa.
  * **Cajero:** Interfaz simplificada y directa al módulo de Punto de Venta (POS), restringiendo acciones administrativas críticas.
* **Punto de Venta (POS):**
  * Búsqueda ágil de productos por código SKU o nombre.
  * Procesamiento de cobros en tiempo real.
  * Generación e impresión de tickets de venta parametrizables.
* **Gestión de Inventarios:**
  * Control de stock mínimo y alertas automáticas de reabastecimiento.
  * Registro de entradas de mercancía vinculadas a proveedores.
  * Trazabilidad completa de movimientos de inventario (ventas, entradas y ajustes).
* **Base de Datos con Datos de Prueba:**
  * Seeders y Factories optimizados para simular un entorno real con datos de productos en español.

---

## 📦 Requisitos Previos

Asegúrate de contar con las siguientes herramientas instaladas en tu servidor o entorno local:

* **PHP:** >= 8.2 (con extensiones `pdo`, `mbstring`, `bcmath`, `xml`)
* **Composer:** >= 2.x
* **Node.js:** >= 18.x y **NPM**
* **Base de datos:** MySQL / MariaDB

---

## 🔧 Guía de Instalación y Configuración

Sigue estos pasos para clonar e instalar el proyecto localmente:

### 1. Clonar el repositorio
```bash
git clone [https://github.com/tu-usuario/stockpro.git](https://github.com/tu-usuario/stockpro.git)
cd stockpro


##Instalar dependencias de PHP y JavaScript

composer install
npm install


##Configurar las variables de entorno

Copia el archivo de ejemplo .env.example y renómbralo a .env: 

cp .env.example .env


##Abre el archivo .env y ajusta las credenciales de tu base de datos y localización:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockpro
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=es
APP_FAKER_LOCALE=es_ES


##Generar la clave de la aplicación:
php artisan key:generate

##Ejecutar migraciones y sembrar la base de datos Este comando creará la estructura de las tablas e insertará usuarios por defecto, datos de configuración del ticket, categorías, proveedores y 20 productos de prueba en español: php artisan migrate:fresh --seed


##Compilar assets y levantar el servidor de desarrollo En una terminal ejecuta el servidor de desarrollo de Laravel: php artisan serve

##En otra terminal ejecuta la compilación de assets de Vite: npm run dev

##El sistema estará accesible en http://127.0.0.1:8000

##Tras ejecutar php artisan migrate:fresh --seed, puedes acceder con los siguientes usuarios de prueba:

##Rol:          Correo Electrónico:  Contraseña:  Redirección Inicial
##Administrador admin@admin.com      password     Dashboard
##Cajero        cajero@cajero.com    password     Punto de Venta (POS)


##Para ejecutar la suite de pruebas unitarias y de integración de PHPUnit: php artisan test