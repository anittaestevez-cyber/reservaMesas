# 🍗 Sistema de Reservas - Restaurante Pollo Roky 🐤

Sistema web para gestión de reservas de mesas de restaurante, desarrollado con PHP y MySQL.

## 📋 Descripción

Sistema que permite a los clientes reservar mesas online y a los administradores gestionar las reservas desde un panel administrativo.

## ✨ Funcionalidades del Sistema

### Para Clientes:
- **Hacer reservas**: Formulario para reservar mesa indicando nombre, teléfono, email, fecha, hora, número de personas y mesa
- **Consultar reserva**: Buscar reserva usando código de reserva y teléfono
- **Ver disponibilidad**: Consultar qué mesas están disponibles por fecha y hora
- **Recibir código de reserva**: Al confirmar se genera un código único (formato: RES######)

### Para Administradores:
- **Login seguro**: Acceso con usuario y contraseña al panel administrativo
- **Ver reservas de hoy**: Lista de todas las reservas del día actual
- **Ver próximas reservas**: Lista de reservas confirmadas de los próximos 7 días
- **Cancelar reservas**: Cambiar estado de reserva a cancelada
- **Reactivar reservas**: Volver a confirmar una reserva cancelada
- **Estadísticas**: Total de reservas confirmadas del día y mesas disponibles
- **Cerrar sesión**: Salir del panel administrativo

## 🛠️ Tecnologías Utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap 5.3.0
- JavaScript

## 📁 Archivos del Proyecto

```
├── index.php              # Página principal para hacer reservas
├── admin.php              # Panel administrativo
├── consultar.php          # Consultar reserva con código
├── disponibilidad.php     # Ver disponibilidad de mesas
├── conexion.php           # Conexión a base de datos
└── database.sql           # Script de creación de base de datos
```

## 🚀 Instalación

### Requisitos
- Servidor local (XAMPP o WAMP)
- PHP 7.4 o superior
- MySQL 5.7 o superior

### Pasos

1. Colocar archivos en carpeta `htdocs` o `www`
2. Iniciar Apache y MySQL
3. Crear base de datos `reservamesa` en phpMyAdmin
4. Importar archivo `database.sql`
5. Acceder a `http://localhost/[carpeta]/index.php`

## 👤 Acceso Administrativo

**Usuario:** admin  
**Contraseña:** admin123

## 📊 Base de Datos

### Tabla `mesas`
- 10 mesas con capacidad de 2 a 8 personas
- Estados: disponible, ocupada, mantenimiento

### Tabla `clientes`
- Almacena: nombre, teléfono, email

### Tabla `reservas`
- Almacena: código, cliente, mesa, fecha, hora, personas, estado
- Estados: confirmada, cancelada

### Tabla `admin`
- Usuario y contraseña para acceso administrativo

## 🎯 Cómo Usar

### Hacer una Reserva
1. Ingresar a index.php
2. Llenar datos: nombre, teléfono, email
3. Seleccionar fecha y hora
4. Indicar número de personas
5. Elegir mesa
6. Confirmar reserva
7. Guardar código de reserva

### Consultar Reserva
1. Ir a consultar.php
2. Ingresar código de reserva
3. Ingresar teléfono
4. Ver detalles de la reserva

### Panel Administrativo
1. Ir a admin.php
2. Ingresar usuario y contraseña
3. Ver dashboard con estadísticas
4. Gestionar reservas del día
5. Ver próximas reservas

## ⚙️ Configuración

### Conexión Base de Datos (conexion.php)
```php
$servidor = "localhost";
$usuario_bd = "root";
$password_bd = "";
$nombre_bd = "reservamesa";
```

### Zona Horaria
El sistema está configurado para Bolivia (UTC-4)

### Horario de Reservas
- De 09:00 a 17:00
- Intervalos de 30 minutos

## 📱 Información del Restaurante

- **Nombre:** Restaurante Pollo Roky 🐤
- **Dirección:** Calle Principal Satélite #123, Santa Cruz
- **Teléfono:** (591) 608-54563
- **Horario:** Lunes a Domingo 09:00 - 17:00

## 🔍 Características Técnicas

- Uso de PDO para consultas seguras
- Validación de disponibilidad antes de confirmar
- Sistema de sesiones para administrador
- Generación automática de códigos únicos
- Actualización automática de datos de clientes existentes
- Diseño responsive con Bootstrap


🍗 **Restaurante Pollo Roky** - Sistema de Reservas 2025