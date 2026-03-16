# SAS Diproma - Sistema de Administración y Servicios

Sistema integral de gestión empresarial diseñado para negocios de tecnología, venta de equipos de cómputo, consolas y servicios de reparación en Honduras. Incluye facturación compatible con el SAR (Servicio de Administración de Rentas), gestión de créditos con cuotas, inventario multi-producto y control de reparaciones.

---

## Tabla de Contenidos

1. [Requisitos del Sistema](#requisitos-del-sistema)
2. [Instalación con Laravel Herd](#instalación-con-laravel-herd)
3. [Configuración de la Base de Datos](#configuración-de-la-base-de-datos)
4. [Poblar la Base de Datos (Seeder)](#poblar-la-base-de-datos-seeder)
5. [Acceso al Sistema](#acceso-al-sistema)
6. [Descripción General del Sistema](#descripción-general-del-sistema)
7. [Módulos del Sistema](#módulos-del-sistema)
8. [Roles y Permisos](#roles-y-permisos)
9. [Estructura de la Base de Datos](#estructura-de-la-base-de-datos)
10. [Estructura del Proyecto](#estructura-del-proyecto)

---

## Requisitos del Sistema

- PHP 8.2 o superior
- Composer 2.x
- MySQL 8.0 o superior (o MariaDB 10.6+)
- Node.js 18+ y npm (para assets del frontend)
- Laravel Herd (recomendado para desarrollo local)

---

## Instalación con Laravel Herd

### Paso 1: Instalar Laravel Herd

Descargá Laravel Herd desde [https://herd.laravel.com](https://herd.laravel.com) e instalalo en tu sistema operativo (Windows o macOS).

Herd ya incluye PHP y Composer preconfigurados, así que no necesitás instalarlos por separado.

### Paso 2: Configurar la carpeta de proyectos en Herd

Abrí la aplicación de Herd y andá a **Settings > General > Paths**. Asegurate de que la carpeta donde vas a clonar el proyecto esté registrada como ruta de Herd. Por defecto Herd usa `~/Herd` en macOS o `C:\Users\TuUsuario\Herd` en Windows.

### Paso 3: Clonar el repositorio

Abrí una terminal y navegá a tu carpeta de Herd:

```bash
cd ~/Herd
git clone <url-del-repositorio> sas-diproma
cd sas-diproma
```

### Paso 4: Instalar dependencias de PHP

```bash
composer install
```

### Paso 5: Configurar el archivo de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Ahora editá el archivo `.env` con los datos de tu base de datos:

```env
APP_NAME="SAS Diproma"
APP_URL=http://sas-diproma.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sas_diproma
DB_USERNAME=root
DB_PASSWORD=
```

Si usás **Herd Pro** con el servicio de MySQL integrado, no necesitás cambiar el host ni el puerto. Si usás **Herd Free**, necesitás tener MySQL o MariaDB instalado por separado (podés usar XAMPP, DBngin, TablePlus, o cualquier servidor MySQL).

### Paso 6: Crear la base de datos

Creá una base de datos llamada `sas_diproma` en tu servidor MySQL. Podés hacerlo desde la terminal:

```bash
mysql -u root -e "CREATE DATABASE sas_diproma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

O desde cualquier cliente de base de datos como TablePlus, phpMyAdmin, HeidiSQL, etc.

### Paso 7: Ejecutar las migraciones

```bash
php artisan migrate
```

### Paso 8: Poblar la base de datos con datos de prueba

```bash
php artisan db:seed
```

Esto va a crear roles, usuarios, categorías, marcas, productos, computadoras, consolas, datos de empresa, facturas, créditos, pagos y reparaciones de ejemplo.

### Paso 9: Crear el enlace simbólico de storage

```bash
php artisan storage:link
```

Esto es necesario para que las imágenes de los créditos (cédula, contrato, garantía) se sirvan correctamente.

### Paso 10: Instalar dependencias del frontend (opcional)

```bash
npm install
npm run build
```

### Paso 11: Acceder al sistema

Si Herd está configurado correctamente, el proyecto estará disponible en:

```
http://sas-diproma.test/admin/login
```

Si el dominio `.test` no resuelve, verificá que Herd esté corriendo y que la carpeta del proyecto esté en la ruta configurada de Herd.

---

## Configuración de la Base de Datos

El sistema usa MySQL por defecto. La configuración se encuentra en el archivo `.env`:

| Variable        | Valor por defecto | Descripción                        |
|-----------------|-------------------|------------------------------------|
| DB_CONNECTION   | mysql             | Driver de base de datos            |
| DB_HOST         | 127.0.0.1         | Host del servidor MySQL            |
| DB_PORT         | 3306              | Puerto de MySQL                    |
| DB_DATABASE     | sas_diproma       | Nombre de la base de datos         |
| DB_USERNAME     | root              | Usuario de MySQL                   |
| DB_PASSWORD     |                   | Contraseña de MySQL (vacía por defecto) |

---

## Poblar la Base de Datos (Seeder)

El seeder crea un conjunto completo de datos de prueba que incluye:

- **4 roles**: admin, propietario, encargado, tecnico
- **7 usuarios** con contraseña `12345678` para todos
- **12 categorías** de productos
- **15 marcas** de equipos
- **14 productos** genéricos (accesorios, periféricos, componentes)
- **8 computadoras** (laptops y desktops con especificaciones)
- **6 consolas** de videojuegos
- **2 empresas** con datos fiscales SAR
- **5 facturas** con sus detalles (líneas de productos)
- **4 créditos** (3 activos pagando + 1 pagado)
- **13 pagos de cuotas** registrados
- **8 reparaciones** en distintos estados

Para ejecutar el seeder de cero (borra todos los datos y los recrea):

```bash
php artisan migrate:fresh --seed
```

---

## Acceso al Sistema

URL de acceso: `http://sas-diproma.test/admin/login`

### Usuarios de prueba

Todos los usuarios tienen la contraseña: **`12345678`**

| Email              | Nombre           | Rol          | Creado por     |
|--------------------|------------------|--------------|----------------|
| admin@gmail.com    | Administrador    | admin        | —              |
| carlos@gmail.com   | Carlos Mendoza   | propietario  | —              |
| maria@gmail.com    | María López      | propietario  | —              |
| jose@gmail.com     | José Hernández   | encargado    | Carlos Mendoza |
| ana@gmail.com      | Ana Martínez     | encargado    | María López    |
| pedro@gmail.com    | Pedro García     | tecnico      | Carlos Mendoza |
| luis@gmail.com     | Luis Rodríguez   | tecnico      | María López    |

---

## Descripción General del Sistema

SAS Diproma es un sistema de gestión empresarial construido con **Laravel 12** y **Filament 3** como panel de administración. Está diseñado para pequeñas y medianas empresas en Honduras que se dedican a la venta de tecnología y servicios de reparación.

El sistema maneja el ciclo completo del negocio: desde el registro del inventario de productos, computadoras y consolas, pasando por la facturación conforme a las normas del SAR (con CAI, rangos autorizados y numeración correlativa), hasta el seguimiento de créditos a plazos con cálculo automático de intereses y cuotas, y la gestión de órdenes de reparación con flujo de estados.

La arquitectura sigue un modelo multi-usuario jerárquico: un administrador tiene acceso total, los propietarios manejan su propia tienda y pueden crear empleados (encargados y técnicos), los encargados gestionan operaciones del día a día, y los técnicos solo tienen acceso a las reparaciones que les corresponden.

---

## Módulos del Sistema

### 1. Gestión de Inventario

El módulo de inventario maneja tres tipos de productos diferentes, cada uno con sus campos específicos:

**Productos genéricos**: artículos como accesorios, componentes, periféricos, cables y consumibles. Se registran con nombre, categoría, marca, precio de venta, costo de adquisición, porcentaje de ISV (Impuesto Sobre Ventas) y stock disponible. Cada producto puede estar activo o inactivo.

**Computadoras**: laptops y desktops con campos adicionales para especificaciones técnicas como procesador, disco duro, memoria RAM y modelo. Manejan un campo de "cantidad" en lugar de "stock" y pueden estar en estado activa o inactiva.

**Consolas**: consolas de videojuegos con un campo especial para la cantidad de mandos/controles incluidos. También manejan stock, precios y el ISV correspondiente.

Todos los productos están asociados a una categoría, una marca y al usuario que los registró. Solo el propietario y sus empleados pueden ver los productos de su tienda. El rol de técnico no tiene acceso a este módulo.

### 2. Categorías y Marcas

Las categorías organizan los productos por tipo (Laptops, Desktops, Accesorios, Componentes, Periféricos, Consolas, Redes, Celulares, Tablets, Audio, Impresoras, Software). Cada categoría pertenece al usuario que la creó y tiene un estado activo/inactivo.

Las marcas representan fabricantes o marcas comerciales (HP, Dell, Lenovo, Asus, Acer, Apple, Sony, Samsung, etc.). También pertenecen al usuario que las creó y tienen estado. Las marcas se usan tanto en el inventario como en las reparaciones para identificar el equipo.

### 3. Facturación (Conforme al SAR)

El sistema genera facturas cumpliendo con los requisitos del SAR (Servicio de Administración de Rentas) de Honduras:

**Datos de Empresa**: cada propietario configura los datos fiscales de su empresa incluyendo nombre, RTN (Registro Tributario Nacional), CAI (Código de Autorización de Impresión), teléfono, dirección, correo y un lema. También se configuran los rangos de facturación autorizados por el SAR (rango desde, rango hasta) y la fecha límite de emisión. El sistema lleva un control del número actual de factura y lo incrementa automáticamente en formato SAR (ejemplo: 000-001-01-00000001).

**Facturas**: al crear una factura se registra el número correlativo, el CAI vigente, la fecha de emisión, los datos del cliente (nombre, RTN, dirección) y los montos desglosados: subtotal sin ISV, total de ISV, bruto, descuento y total final. Cada factura puede incluir múltiples líneas de productos.

**Detalle de factura**: cada línea de la factura es polimórfica, es decir, puede referenciar un producto genérico, una computadora o una consola. Se registra el tipo, la cantidad, el precio unitario, el porcentaje de ISV, el ISV calculado, el subtotal, el total y el costo (para cálculo de utilidades).

El sistema avisa cuando quedan pocas facturas en el rango autorizado (15 o menos) para que el propietario gestione una nueva autorización ante el SAR.

### 4. Gestión de Créditos

El módulo de créditos permite registrar ventas a plazos con las siguientes características:

**Registro del crédito**: se captura el nombre del cliente, número de cédula, monto total, plazo en meses, periodicidad de pago (semanal, quincenal o mensual), tasa de interés y descripción de la garantía. El sistema calcula automáticamente la cuota correspondiente.

**Documentación**: cada crédito puede tener imágenes adjuntas de la cédula del cliente, el contrato firmado y la foto de la garantía. Estas imágenes se almacenan en el disco público del servidor.

**Pagos de cuotas**: se registra cada pago con el monto, la fecha y quién lo procesó. El sistema distingue entre cuotas normales y abonos extraordinarios. Después de cada pago se actualiza el saldo actual del crédito.

**Recálculo de última cuota**: cuando el saldo restante es menor que la cuota regular, el sistema recalcula automáticamente la última cuota sumando los intereses del período al saldo pendiente, evitando cobros de más o de menos.

**Estados**: un crédito puede estar "pagando" (activo) o "pagado" (completado cuando el saldo llega a cero).

### 5. Gestión de Reparaciones

El módulo de reparaciones gestiona el flujo completo de un servicio de reparación:

**Registro**: se captura el teléfono y nombre del cliente, el tipo de equipo (laptop, desktop, celular, tablet, consola, impresora, etc.), la marca, el modelo, las observaciones del problema, la pieza necesaria, el costo de las piezas, la mano de obra y el anticipo del cliente. El sistema calcula automáticamente el total (costo de piezas + mano de obra) y el monto restante (total - anticipo).

**Flujo de estados**: cada reparación pasa por cuatro estados:

- **Pendiente**: la orden fue registrada pero no se ha comenzado a trabajar.
- **En proceso**: un técnico está trabajando en la reparación.
- **Completado**: la reparación terminó y está lista para ser retirada por el cliente.
- **Entregado**: el cliente retiró su equipo y se registra la fecha de retiro.

**Recibos**: cuando una reparación se marca como entregada, se puede generar un recibo de entrega para el cliente.

**Restricciones por rol**: los técnicos solo pueden ver las reparaciones que están "en proceso" y marcarlas como "completado". No tienen acceso al resto de estados ni a la creación de nuevas reparaciones.

### 6. Gestión de Usuarios

El sistema implementa una jerarquía de usuarios con creación de subusuarios:

- El **administrador** puede crear y gestionar cualquier usuario con cualquier rol.
- Los **propietarios** pueden crear encargados y técnicos que quedan vinculados a ellos (campo `created_by`). Solo pueden ver y administrar a sus propios subusuarios.
- Los **encargados** y **técnicos** no pueden crear otros usuarios.

Cada usuario tiene un correo electrónico único, nombre y una contraseña. El correo se usa como credencial de acceso al sistema.

---

## Roles y Permisos

El sistema tiene 4 roles con diferentes niveles de acceso:

### Admin (role_id = 1)

Acceso total al sistema. Puede ver todos los datos de todos los usuarios, crear usuarios con cualquier rol, acceder a todos los módulos sin restricción. Es el superusuario del sistema.

### Propietario (role_id = 2)

Representa al dueño de una tienda o negocio. Puede crear subusuarios con rol de encargado o técnico. Tiene acceso completo a todos los módulos pero solo ve sus propios datos y los de sus subusuarios. Puede configurar los datos de empresa y los rangos de facturación del SAR. No puede ver ni gestionar a otros propietarios ni al administrador.

### Encargado (role_id = 3)

Es un empleado de confianza del propietario. Tiene acceso a inventario, facturación, créditos y reparaciones, pero no puede crear usuarios. No puede ver ni modificar la configuración de datos de empresa (la sección de Configuración está oculta en el menú). Solo ve los datos asociados a su propietario.

### Técnico (role_id = 4)

Rol más restringido. Solo tiene acceso al módulo de reparaciones y únicamente puede ver las reparaciones que están "en proceso" para marcarlas como "completado". No tiene acceso a inventario, facturación, créditos, gestión de usuarios ni configuración de empresa.

### Tabla resumen de permisos

| Módulo                 | Admin | Propietario | Encargado | Técnico |
|------------------------|:-----:|:-----------:|:---------:|:-------:|
| Productos              |  Si   |     Si      |    Si     |   No    |
| Computadoras           |  Si   |     Si      |    Si     |   No    |
| Consolas               |  Si   |     Si      |    Si     |   No    |
| Categorías             |  Si   |     Si      |    Si     |   No    |
| Marcas                 |  Si   |     Si      |    Si     |   No    |
| Facturas               |  Si   |     Si      |    Si     |   No    |
| Créditos               |  Si   |     Si      |    Si     |   No    |
| Reparaciones           |  Si   |     Si      |    Si     | Limitado|
| Datos de Empresa       |  Si   |     Si      |    No     |   No    |
| Gestión de Usuarios    |  Si   |     Si      |    No     |   No    |

---

## Estructura de la Base de Datos

El sistema tiene 16 tablas organizadas de la siguiente forma:

### Tablas de autenticación

- **roles**: almacena los 4 roles del sistema (admin, propietario, encargado, tecnico).
- **users**: usuarios del sistema con nombre, email, contraseña, rol y referencia al usuario creador.
- **password_reset_tokens**: tokens para recuperación de contraseña.
- **sessions**: sesiones activas de los usuarios.

### Tablas de inventario

- **categorias**: categorías de productos (nombre, estado activo/inactivo, usuario dueño).
- **marcas**: marcas comerciales (nombre, estado, usuario dueño).
- **productos**: productos genéricos con precio, costo, ISV y stock.
- **computadoras**: equipos de cómputo con especificaciones técnicas (procesador, disco, RAM).
- **consolas**: consolas de videojuegos con cantidad de mandos y stock.

### Tablas de facturación

- **datos_empresa**: datos fiscales de la empresa (RTN, CAI, rangos SAR, dirección, teléfono).
- **facturas**: cabecera de facturas con número correlativo, datos del cliente y totales.
- **productosfactura**: detalle de facturas con referencia polimórfica a productos, computadoras o consolas.

### Tablas de créditos

- **creditos**: créditos a plazos con monto, cuotas, interés, saldo y estado.
- **credito_imagenes**: imágenes de documentos del crédito (cédula, contrato, garantía).
- **pagos_cuotas**: registro individual de cada pago realizado a un crédito.

### Tablas de reparaciones

- **reparaciones**: órdenes de reparación con datos del cliente, equipo, costos y estado del flujo.

---

## Estructura del Proyecto

```
sas-diproma/
├── app/
│   ├── Filament/
│   │   ├── Pages/
│   │   │   └── Dashboard.php              # Página principal del panel
│   │   └── Resources/
│   │       ├── CategoriaResource.php       # CRUD de categorías
│   │       ├── MarcaResource.php           # CRUD de marcas
│   │       ├── ProductoResource.php        # CRUD de productos genéricos
│   │       ├── ComputadoraResource.php     # CRUD de computadoras
│   │       ├── ConsolaResource.php         # CRUD de consolas
│   │       ├── FacturaResource.php         # Visualización de facturas
│   │       ├── CreditoResource.php         # Gestión de créditos
│   │       ├── ReparacionResource.php      # Gestión de reparaciones
│   │       ├── UserResource.php            # Gestión de usuarios
│   │       ├── DatosEmpresaResource.php    # Configuración fiscal
│   │       └── FinanzasResource.php        # Reportes financieros
│   ├── Helpers/
│   │   └── Permisos.php                    # Lógica centralizada de permisos
│   ├── Models/                             # 15 modelos Eloquent
│   ├── Policies/                           # Políticas de autorización
│   └── Providers/
│       └── Filament/
│           └── AdminPanelProvider.php       # Configuración del panel Filament
├── database/
│   ├── migrations/                         # Migraciones de todas las tablas
│   └── seeders/
│       └── DatabaseSeeder.php              # Seeder completo con datos de prueba
├── routes/
│   └── web.php                             # Redirige "/" a "/admin/login"
├── .env.example                            # Plantilla de variables de entorno
├── composer.json                           # Dependencias PHP
└── README.md                               # Este archivo
```

---

## Tecnologías Utilizadas

- **Laravel 12**: Framework PHP para el backend
- **Filament 3.0**: Panel de administración con componentes Livewire
- **MySQL**: Base de datos relacional
- **Tailwind CSS**: Estilos del panel (integrado en Filament)
- **Livewire**: Componentes reactivos del frontend (integrado en Filament)

---

## Comandos Útiles

```bash
# Ejecutar migraciones
php artisan migrate

# Resetear base de datos y poblar con datos de prueba
php artisan migrate:fresh --seed

# Solo ejecutar el seeder (sin resetear)
php artisan db:seed

# Crear enlace simbólico de storage
php artisan storage:link

# Limpiar caché
php artisan optimize:clear

# Ver rutas registradas
php artisan route:list
```

---

## Solución de Problemas Comunes

**El dominio .test no funciona**: verificá que Laravel Herd esté corriendo y que la carpeta del proyecto esté en la ruta configurada en Herd. Reiniciá Herd si es necesario.

**Error de conexión a la base de datos**: asegurate de que MySQL esté corriendo y que los datos en el archivo `.env` sean correctos. Si usás Herd Free, necesitás un servidor MySQL externo.

**Error "Class not found"**: ejecutá `composer dump-autoload` para regenerar el autoloader.

**Las imágenes de créditos no se muestran**: ejecutá `php artisan storage:link` para crear el enlace simbólico entre `storage/app/public` y `public/storage`.

**Errores de permisos en storage**: en Linux/macOS ejecutá `chmod -R 775 storage bootstrap/cache`.
