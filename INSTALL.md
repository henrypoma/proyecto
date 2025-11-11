# Guía de Instalación Rápida

## Pasos para instalar el sistema

### 1. Requisitos previos

Asegúrate de tener instalado:
- PHP >= 7.4
- MySQL o MariaDB
- Composer
- Apache o Nginx

### 2. Instalación

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar variables de entorno
cp .env.example .env
# Edita .env con tus credenciales de base de datos

# 3. Crear base de datos
mysql -u root -p
CREATE DATABASE login_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# 4. Ejecutar migraciones
php migrate.php
```

### 3. Configurar servidor web

#### Opción A: PHP Built-in Server (Desarrollo)
```bash
cd public
php -S localhost:8000
```

#### Opción B: Apache
Configurar VirtualHost apuntando a la carpeta `public/`

#### Opción C: Nginx
Configurar server block apuntando a la carpeta `public/`

### 4. Acceder a la aplicación

1. Abre tu navegador
2. Navega a la URL configurada (ej: http://localhost:8000)
3. Inicia sesión con las credenciales por defecto:
   - Email: admin@admin.com
   - Password: admin123

### 5. ¡Listo!

Ahora puedes comenzar a usar el sistema.

## Problemas comunes

### Error: "Connection refused"
- Verifica que MySQL esté ejecutándose
- Verifica las credenciales en `.env`

### Error: "Class not found"
- Ejecuta: `composer dump-autoload`

### Página en blanco
- Verifica los logs de PHP
- Asegúrate de que `vendor/` exista

## Siguiente paso

Lee el archivo [README.md](README.md) para más información sobre el uso y características del sistema.
