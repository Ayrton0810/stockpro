<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manual de Usuario - StockPro</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1F2937;
            line-height: 1.6;
            font-size: 12px;
        }
        
        /* Encabezado Principal */
        .header {
            text-align: center;
            border-bottom: 3px solid #4F46E5;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #4F46E5;
            font-size: 26px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            color: #6B7280;
            font-size: 13px;
            margin: 4px 0 0 0;
            font-weight: bold;
        }

        /* Secciones y Títulos */
        .section-title {
            background-color: #4F46E5;
            color: #FFFFFF;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            margin-top: 20px;
            margin-bottom: 12px;
            text-transform: uppercase;
        }
        .sub-title {
            color: #3730A3;
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid #E5E7EB;
            padding-bottom: 4px;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        /* Cajas Informativas */
        .box {
            background-color: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-left: 4px solid #4F46E5;
            padding: 10px 14px;
            margin-bottom: 12px;
            border-radius: 2px;
        }
        .box-title {
            font-weight: bold;
            color: #111827;
            font-size: 12px;
            margin-bottom: 4px;
        }
        .box-alert {
            background-color: #FEF3C7;
            border: 1px solid #FCD34D;
            border-left: 4px solid #F59E0B;
            padding: 8px 12px;
            margin: 10px 0;
            color: #92400E;
        }

        /* Tablas Explicativas */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #E5E7EB;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background-color: #EEF2FF;
            color: #3730A3;
            font-weight: bold;
        }

        /* Badges de Roles */
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 10px;
            display: inline-block;
        }
        .badge-admin { background-color: #FEE2E2; color: #991B1B; }
        .badge-cajero { background-color: #D1FAE5; color: #065F46; }

        /* Listas pasadas a HTML limpio */
        ol, ul {
            margin: 6px 0 12px 20px;
            padding: 0;
        }
        li {
            margin-bottom: 6px;
        }
        strong {
            color: #111827;
        }
        code {
            background-color: #F3F4F6;
            padding: 2px 4px;
            border-radius: 3px;
            font-family: monospace;
            color: #C026D3;
        }

        /* Pie de página */
        .footer {
            position: fixed;
            bottom: 0px;
            left: 0px;
            right: 0px;
            height: 20px;
            text-align: center;
            font-size: 10px;
            color: #9CA3AF;
            border-top: 1px solid #E5E7EB;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    <div class="footer">
        StockPro - Sistema de Gestión de Inventario y Punto de Venta | Manual Oficial de Usuario
    </div>

    <!-- ENCABEZADO -->
    <div class="header">
        <h1>StockPro</h1>
        <p>MANUAL DE USUARIO Y GUÍA DIDÁCTICA OPERATIVA</p>
    </div>

    <!-- INTRODUCCIÓN Y DICCIONARIO -->
    <div class="section-title">1. Introducción y Conceptos Básicos</div>
    <p>Bienvenido a <strong>StockPro</strong>. Este sistema está diseñado para ayudarte a llevar el control exacto de la mercancía de tu negocio y procesar las ventas a los clientes de forma rápida y sin errores. Antes de comenzar, explicaremos las palabras clave del sistema:</p>

    <div class="box">
        <div class="box-title">¿Qué es el Stock?</div>
         Es el número total de unidades de un producto disponibles en tu tienda o almacén para ser vendidas. Ejemplo: Si tienes 12 botellas de agua en el estante, tu <strong>stock actual es 12</strong>.
    </div>

    <div class="box">
        <div class="box-title">¿Qué es un Código SKU?</div>
         Es el código único o número de identificación que tiene cada producto (similar al número de cédula de una persona). Permite que el sistema reconozca de inmediato cuál artículo estás vendiendo o registrando sin confundirlo con otro. Ejemplo: <code>SKU-BEB-001</code>.
    </div>

    <div class="box">
        <div class="box-title">¿Qué es el Stock Mínimo y Alerta de Reabastecimiento?</div>
         Es una cantidad límite que defines en el sistema. Cuando las ventas hacen que el stock de un producto caiga por debajo de este límite, el sistema mostrará una **alerta visual en amarillo** para recordarte que debes comprar más mercancía antes de que se agote.
    </div>

    <!-- ROLES DE USUARIO -->
    <div class="section-title">2. Accesos y Roles de Usuario</div>
    <p>El sistema cuenta con dos tipos de cuentas para proteger la seguridad del negocio:</p>

    <table>
        <thead>
            <tr>
                <th>Rol de Usuario</th>
                <th>Área de Ingreso</th>
                <th>Permisos y Funciones Habilitadas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge badge-admin">ADMINISTRADOR</span></td>
                <td>Dashboard General</td>
                <td>
                    Acceso total al sistema:
                    <ul>
                        <li>Ver ganancias, totales y métricas en el Dashboard.</li>
                        <li>Crear, editar o eliminar Productos, Categorías y Proveedores.</li>
                        <li>Gestión de Usuarios (Creación de cuentas para empleados).</li>
                        <li>Entradas y Ajustes de Inventario.</li>
                        <li>Configuración del Ticket y Datos del Negocio.</li>
                        <li>Descarga de Reportes en PDF y Excel.</li>
                    </ul>
                </td>
            </tr>
            <tr>
                <td><span class="badge badge-cajero">CAJERO</span></td>
                <td>Punto de Venta (POS)</td>
                <td>
                    Acceso exclusivo para facturación:
                    <ul>
                        <li>Búsqueda de productos en la caja registradora.</li>
                        <li>Procesamiento de cobros y generación de tickets.</li>
                        <li>Protección automática: No tiene acceso a los paneles de administración ni a los reportes financieros.</li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- GUÍA PASO A PASO DE MÓDULOS -->
    <div class="section-title">3. Guía Operativa de Módulos</div>

    <div class="sub-title">A. Inicio de Sesión (Login)</div>
    <ol>
        <li>Abre el navegador e ingresa a la dirección web del sistema.</li>
        <li>Ingresa tu <strong>Correo Electrónico</strong> y tu <strong>Contraseña</strong>.</li>
        <li>Haz clic en el botón <strong>Iniciar Sesión</strong>.</li>
        <li>El sistema identificará tu rol y te llevará automáticamente a tu área correspondiente (Dashboard para Administradores o Punto de Venta para Cajeros).</li>
    </ol>

    <div class="sub-title">B. Módulo de Punto de Venta (POS)</div>
    <p>Es la pantalla donde se cobran las ventas diarias. Sigue estos pasos para procesar una compra:</p>
    <ol>
        <li><strong>Buscar Producto:</strong> Escribe el nombre del artículo o su código SKU en el cuadro de búsqueda.</li>
        <li><strong>Agregar al Carrito:</strong> Haz clic sobre el producto deseado para sumarlo a la lista de venta.</li>
        <li><strong>Ajustar Cantidades:</strong> Si el cliente lleva múltiples unidades de un mismo producto, modifica el número en la columna de cantidad.</li>
        <li><strong>Comprobar el Total:</strong> Revisa el monto final a cobrar ubicado en la parte inferior.</li>
        <li><strong>Completar la Venta:</strong> Haz clic en el botón <strong>Procesar Venta</strong>. El sistema descontará automáticamente los productos vendidos de tu inventario e imprimirá el recibo de compra.</li>
    </ol>

    <div class="box-alert">
        <strong>Importante:</strong> Si intentas vender un producto que tiene stock cero (0), el sistema impedirá la transacción para evitar diferencias en tu inventario.
    </div>

    <div class="sub-title">C. Módulo de Inventario y Entradas de Mercancía</div>
    <p>Utilízalo cuando llegue mercancía nueva enviada por un proveedor:</p>
    <ol>
        <li>Dirígete al menú <strong>Inventario</strong> y haz clic en <strong>Nueva Entrada</strong>.</li>
        <li>Selecciona el <strong>Proveedor</strong> que despachó los productos.</li>
        <li>Selecciona el <strong>Producto</strong> e ingresa la <strong>Cantidad de unidades</strong> recibidas.</li>
        <li>Ingresa el <strong>Precio de Costo</strong> (el precio pagado al proveedor por cada unidad).</li>
        <li>Haz clic en <strong>Guardar Entrada</strong>. El stock del producto se actualizará sumando el nuevo lote inmediatamente.</li>
    </ol>

    <div class="sub-title">D. Gestión de Usuarios y Personal</div>
    <ol>
        <li>Accede al menú <strong>Usuarios</strong> y haz clic en <strong>Crear Nuevo Usuario</strong>.</li>
        <li>Rellena los datos básicos (Nombre completo, Correo electrónico).</li>
        <li>Asigna el **Rol**: Elige <code>Cajero</code> si el nuevo empleado solo operará la caja registradora, o <code>Administrador</code> si requerirá acceso gerencial.</li>
        <li>Asigna la contraseña inicial y guarda los cambios.</li>
    </ol>

    <!-- PREGUNTAS FRECUENTES -->
    <div class="section-title">4. Preguntas Frecuentes y Solución de Problemas</div>

    <div class="box">
        <div class="box-title">¿Qué hago si aparece el mensaje "No tienes permisos para acceder a esta sección"?</div>
        Este mensaje aparece si un usuario con rol <strong>Cajero</strong> intenta ingresar a un área reservada para Administradores (como el Dashboard o la lista de Usuarios). Si requieres acceso a esa sección, solicita a un Administrador que actualice el rol de tu cuenta.
    </div>

    <div class="box">
        <div class="box-title">¿Cómo cambio el nombre o RIF/Tax ID que sale en los recibos de impresión?</div>
        Inicia sesión como Administrador, ve al menú <strong>Configuración</strong>, actualiza el Nombre del Negocio, Dirección, Teléfono y Mensaje del Recibo, y presiona <strong>Guardar Cambios</strong>. Todos los recibos futuros tomarán estos nuevos datos.
    </div>

</body>
</html>