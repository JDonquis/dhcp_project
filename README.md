# DHCP Manager

Aplicación de escritorio para gestionar configuraciones DHCP de servidores Linux.

![Screenshot DHCP Manager V2](./public/assets/img/dhcpmanager2.png)

## Requisitos

- PHP 8.2+
- Composer
- Node.js 18+
- MariaDB/MySQL
- Git

## Instalación

```bash
# Clonar repositorio
git clone https://github.com/JDonquis/dhcp-manager.git
cd dhcp-project

# Instalar dependencias PHP
composer install

# Instalar dependencias Node
npm install

# Copiar y configurar entorno
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate

# Crear base de datos
mysql -u root -p -e "CREATE DATABASE dhcp_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Ejecutar migraciones
php artisan migrate

# (Opcional) Poblar con datos de prueba
php artisan db:seed

# Compilar assets
npm run build
```

## Configuración

Editar `.env` con las credenciales de base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dhcp_project
DB_USERNAME=root
DB_PASSWORD=tu_password
```

## Uso

### Servidor de desarrollo web

```bash
php artisan serve
```

### Aplicación de escritorio (NativePHP)

```bash
php artisan native:serve
```

### Comandos Artisan útiles

```bash
php artisan migrate          # Ejecutar migraciones
php artisan db:seed         # Poblar base de datos
php artisan db:seed --class=Database\\Seeders\\DemoSeeder  # Datos de demostración
php artisan migrate:fresh   # Reiniciar base de datos
php artisan migrate:fresh --seed  # Reiniciar y poblar
```

## Tecnologías

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Blade Templates, Tailwind CSS 4, Vite
- **Base de datos**: MariaDB/MySQL
- **Escritorio**: NativePHP

## Estructura del proyecto

```
app/
├── Http/Controllers/    # Controladores de la aplicación
├── Models/              # Modelos Eloquent
├── Services/            # Lógica de negocio
└── Notifications/       # Sistema de notificaciones

database/
├── migrations/          # Estructura de base de datos
└── seeders/             # Datos iniciales

resources/views/
├── admin/               # Vistas del panel de administración
└── login/               # Vistas de autenticación

routes/web.php           # Definición de rutas
```

## Funcionalidades

### Gestión de Redes
- Configurar subred y máscara de red
- Definir opciones y parámetros DHCP globales
- Generar archivo `dhcpd.conf`

### Gestión de Hosts
- Registrar dispositivos con MAC y dirección IP
- Asignar hosts a departamentos y grupos
- Validar unicidad de MAC e IP

### Gestión de Departamentos
- Crear departamentos con rangos de IP específicos
- Validar que los rangos no se superpongan
- Control de IPs disponibles vs asignadas

### Gestión de Grupos
- Organizar hosts dentro de departamentos
- Reasignación automática de hosts al modificar grupos

### Gestión de Usuarios
- Autenticación con nombre de usuario y contraseña
- Sistema de notificaciones para cambios
- Recuperación de contraseña con contraseña maestra

## Generación de configuración DHCP

Para generar el archivo de configuración DHCP compatible con `/etc/dhcp/dhcpd.conf`:

1. Configurar la red en el panel de administración
2. Registrar hosts, departamentos y grupos
3. Usar la función de generación de configuración
4. Copiar el archivo generado al servidor DHCP

## Datos de prueba

El seeder incluye un usuario de demostración:

| Campo | Valor |
|-------|-------|
| Usuario | admin |
| Contraseña | password |

## Contacto

- Email: juandonquis07@gmail.com

## Licencia

Copyright (c) Secretaria de Salud. All rights reserved.
