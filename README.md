# Sistema de Login con Dashboard y Gestión de Usuarios

Sistema completo de autenticación con dashboard y módulo de gestión de usuarios por roles, desarrollado en PHP puro con Composer, Tailwind CSS y JavaScript.

## 🚀 Características

- ✅ Sistema de autenticación (Login/Registro/Logout)
- ✅ Dashboard interactivo con estadísticas
- ✅ Gestión completa de usuarios (CRUD)
- ✅ Sistema de roles y permisos (Admin, Manager, User)
- ✅ Interfaz moderna y responsive con Tailwind CSS
- ✅ Validaciones frontend y backend
- ✅ Protección CSRF
- ✅ Seguridad con hash de contraseñas (bcrypt)
- ✅ Configuración mediante archivo .env
- ✅ Arquitectura MVC
- ✅ PDO para conexión segura a base de datos

## 📋 Requisitos

- PHP >= 7.4
- MySQL >= 5.7 o MariaDB >= 10.2
- Composer
- Apache (con mod_rewrite habilitado) o Nginx

## 🔧 Instalación

### 1. Clonar o descargar el proyecto

```bash
git clone <url-del-repositorio>
cd proyecto
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar variables de entorno

Copia el archivo `.env.example` a `.env` y configura tus credenciales:

```bash
cp .env.example .env
```

Edita el archivo `.env`:

```env
# Configuración de la aplicación
APP_NAME="Login Dashboard"
APP_ENV=development
APP_URL=http://localhost

# Configuración de base de datos
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=login_dashboard
DB_USERNAME=root
DB_PASSWORD=tu_password

# Configuración de sesión
SESSION_LIFETIME=7200
SESSION_NAME=app_session

# Configuración de seguridad
HASH_ALGO=PASSWORD_BCRYPT
HASH_COST=12
```

### 4. Crear la base de datos

Crea una base de datos MySQL:

```sql
CREATE DATABASE login_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Ejecutar migraciones

El sistema incluye un script de migración que crea todas las tablas necesarias y datos iniciales:

```bash
php migrate.php
```

Este comando creará:
- Tabla de roles (admin, manager, user)
- Tabla de usuarios
- Tabla de permisos
- Tabla pivot role_permission
- Usuario administrador por defecto

### 6. Configurar el servidor web

#### Apache

Si usas Apache, el archivo `.htaccess` ya está configurado en la carpeta `public/`.

Configura el DocumentRoot hacia la carpeta `public/`:

```apache
<VirtualHost *:80>
    ServerName login-dashboard.local
    DocumentRoot "/ruta/al/proyecto/public"

    <Directory "/ruta/al/proyecto/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name login-dashboard.local;
    root /ruta/al/proyecto/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### PHP Built-in Server (Solo para desarrollo)

```bash
cd public
php -S localhost:8000
```

Accede a: `http://localhost:8000`

## 👤 Credenciales por Defecto

Después de ejecutar las migraciones, puedes iniciar sesión con:

- **Email:** admin@admin.com
- **Password:** admin123

## 📁 Estructura del Proyecto

```
proyecto/
├── config/
│   └── config.php              # Configuración de la aplicación
├── database/
│   └── migrations/             # Archivos de migración (futuro)
├── public/                     # Directorio público (Document Root)
│   ├── css/
│   │   └── custom.css         # Estilos personalizados
│   ├── js/
│   │   └── app.js             # JavaScript de la aplicación
│   ├── dashboard/
│   │   ├── index.php          # Dashboard principal
│   │   └── users/             # Módulo de usuarios
│   │       ├── index.php
│   │       ├── create.php
│   │       ├── edit.php
│   │       └── delete.php
│   ├── .htaccess              # Configuración Apache
│   ├── index.php              # Punto de entrada
│   ├── login.php              # Página de login
│   ├── register.php           # Página de registro
│   └── logout.php             # Cerrar sesión
├── src/
│   ├── Controllers/
│   │   └── AuthController.php # Controlador de autenticación
│   ├── Database/
│   │   ├── Connection.php     # Conexión a BD
│   │   └── Migration.php      # Sistema de migraciones
│   ├── Middleware/
│   │   └── Auth.php           # Middleware de autenticación
│   ├── Models/
│   │   ├── User.php           # Modelo de Usuario
│   │   └── Role.php           # Modelo de Rol
│   └── helpers.php            # Funciones helper
├── views/
│   ├── auth/
│   │   ├── login.php          # Vista de login
│   │   └── register.php       # Vista de registro
│   ├── dashboard/
│   │   └── index.php          # Vista del dashboard
│   ├── layouts/
│   │   ├── app.php            # Layout principal
│   │   ├── guest.php          # Layout para invitados
│   │   └── dashboard.php      # Layout del dashboard
│   └── users/
│       ├── index.php          # Lista de usuarios
│       ├── create.php         # Crear usuario
│       └── edit.php           # Editar usuario
├── vendor/                    # Dependencias de Composer
├── .env                       # Variables de entorno
├── .env.example              # Ejemplo de variables
├── .gitignore                # Archivos ignorados por Git
├── composer.json             # Dependencias del proyecto
├── migrate.php               # Script de migración
└── README.md                 # Este archivo
```

## 🔐 Roles y Permisos

El sistema incluye tres roles por defecto:

### Admin
- Acceso total al sistema
- Puede ver, crear, editar y eliminar usuarios
- Acceso completo al dashboard

### Manager
- Puede ver y editar usuarios
- No puede crear ni eliminar usuarios
- Acceso al dashboard

### User
- Solo puede acceder al dashboard
- No tiene permisos sobre usuarios

## 📚 Uso de la Aplicación

### Iniciar Sesión
1. Accede a la URL del proyecto
2. Ingresa tus credenciales
3. Serás redirigido al dashboard

### Crear Usuario (Solo Admin)
1. Inicia sesión como administrador
2. Ve a "Usuarios" en el menú lateral
3. Haz clic en "Nuevo Usuario"
4. Completa el formulario
5. Haz clic en "Crear Usuario"

### Editar Usuario (Admin y Manager)
1. Ve a la lista de usuarios
2. Haz clic en el ícono de editar (lápiz)
3. Modifica los campos necesarios
4. Haz clic en "Actualizar Usuario"

### Eliminar Usuario (Solo Admin)
1. Ve a la lista de usuarios
2. Haz clic en el ícono de eliminar (papelera)
3. Confirma la eliminación

## 🛠️ Tecnologías Utilizadas

- **Backend:**
  - PHP 7.4+
  - PDO (PHP Data Objects)
  - Composer

- **Frontend:**
  - Tailwind CSS (via CDN)
  - Alpine.js (para interactividad)
  - Font Awesome (iconos)
  - JavaScript vanilla

- **Base de Datos:**
  - MySQL / MariaDB

- **Librerías PHP:**
  - vlucas/phpdotenv - Gestión de variables de entorno
  - symfony/var-dumper - Debug mejorado

## 🔒 Seguridad

El sistema implementa múltiples capas de seguridad:

- ✅ Protección CSRF en todos los formularios
- ✅ Validación de datos en frontend y backend
- ✅ Hash de contraseñas con bcrypt (cost 12)
- ✅ Prepared statements para prevenir SQL injection
- ✅ Escape de datos HTML para prevenir XSS
- ✅ Headers de seguridad configurados
- ✅ Validación de permisos en cada acción
- ✅ Sesiones seguras
- ✅ Protección de archivos sensibles (.env, composer.json)

## 🐛 Solución de Problemas

### Error de conexión a la base de datos

Verifica que:
1. MySQL esté ejecutándose
2. Las credenciales en `.env` sean correctas
3. La base de datos exista
4. El usuario tenga permisos suficientes

### Página en blanco

1. Habilita la visualización de errores en `php.ini`:
   ```ini
   display_errors = On
   error_reporting = E_ALL
   ```
2. Verifica los logs de PHP y Apache/Nginx
3. Asegúrate de que todas las dependencias estén instaladas: `composer install`

### CSS no se carga

1. Verifica que el DocumentRoot apunte a la carpeta `public/`
2. Verifica que Tailwind CSS esté cargando desde el CDN
3. Limpia la caché del navegador

### Sesiones no funcionan

1. Verifica que PHP tenga permisos de escritura en el directorio de sesiones
2. Comprueba la configuración de sesiones en `php.ini`
3. Asegúrate de que `session_start()` se llame antes de cualquier salida

## 📝 Personalización

### Cambiar colores del tema

Edita las clases de Tailwind CSS en los archivos de vista. Por ejemplo, para cambiar el color principal de azul a verde:

```html
<!-- De -->
<button class="bg-blue-600 hover:bg-blue-700">

<!-- A -->
<button class="bg-green-600 hover:bg-green-700">
```

### Agregar nuevos roles

1. Inserta el rol en la tabla `roles`
2. Asigna permisos en la tabla `role_permission`
3. Actualiza las vistas según sea necesario

### Agregar nuevos permisos

1. Inserta el permiso en la tabla `permissions`
2. Asígnalo a los roles correspondientes en `role_permission`
3. Usa la función helper `can('permiso.nombre')` en tus vistas y controladores

## 🤝 Contribuir

Si deseas contribuir al proyecto:

1. Fork el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la [Licencia MIT](LICENSE).

## 👨‍💻 Autor

Desarrollado con ❤️ para la comunidad

## 📞 Soporte

Si tienes preguntas o necesitas ayuda:

- Abre un issue en el repositorio
- Revisa la documentación
- Contacta al equipo de desarrollo

---

**¡Disfruta usando el sistema!** 🎉
