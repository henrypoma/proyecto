<?php

namespace App\Database;

use PDO;

class Migration
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function run(): void
    {
        echo "Ejecutando migraciones...\n";

        // Crear tabla de roles
        $this->createRolesTable();
        echo "✓ Tabla 'roles' creada\n";

        // Crear tabla de usuarios
        $this->createUsersTable();
        echo "✓ Tabla 'users' creada\n";

        // Crear tabla de permisos (opcional para extensión futura)
        $this->createPermissionsTable();
        echo "✓ Tabla 'permissions' creada\n";

        // Crear tabla pivot role_permission
        $this->createRolePermissionTable();
        echo "✓ Tabla 'role_permission' creada\n";

        // Insertar roles por defecto
        $this->seedRoles();
        echo "✓ Roles insertados\n";

        // Insertar permisos por defecto
        $this->seedPermissions();
        echo "✓ Permisos insertados\n";

        // Insertar usuario administrador por defecto
        $this->seedAdmin();
        echo "✓ Usuario administrador creado (email: admin@admin.com, password: admin123)\n";

        echo "\n¡Migraciones completadas exitosamente!\n";
    }

    private function createRolesTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS roles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL UNIQUE,
            description VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->db->exec($sql);
    }

    private function createUsersTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role_id INT NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->db->exec($sql);
    }

    private function createPermissionsTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS permissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL UNIQUE,
            description VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->db->exec($sql);
    }

    private function createRolePermissionTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS role_permission (
            role_id INT NOT NULL,
            permission_id INT NOT NULL,
            PRIMARY KEY (role_id, permission_id),
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
            FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->db->exec($sql);
    }

    private function seedRoles(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrador del sistema con acceso total'],
            ['name' => 'manager', 'description' => 'Gestor con permisos de administración limitados'],
            ['name' => 'user', 'description' => 'Usuario estándar con permisos básicos'],
        ];

        $stmt = $this->db->prepare("INSERT IGNORE INTO roles (name, description) VALUES (?, ?)");
        foreach ($roles as $role) {
            $stmt->execute([$role['name'], $role['description']]);
        }
    }

    private function seedPermissions(): void
    {
        $permissions = [
            ['name' => 'users.view', 'description' => 'Ver usuarios'],
            ['name' => 'users.create', 'description' => 'Crear usuarios'],
            ['name' => 'users.edit', 'description' => 'Editar usuarios'],
            ['name' => 'users.delete', 'description' => 'Eliminar usuarios'],
            ['name' => 'dashboard.view', 'description' => 'Ver dashboard'],
        ];

        $stmt = $this->db->prepare("INSERT IGNORE INTO permissions (name, description) VALUES (?, ?)");
        foreach ($permissions as $permission) {
            $stmt->execute([$permission['name'], $permission['description']]);
        }

        // Asignar todos los permisos al rol admin
        $adminRoleId = $this->db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();
        $permissionIds = $this->db->query("SELECT id FROM permissions")->fetchAll(PDO::FETCH_COLUMN);

        $stmt = $this->db->prepare("INSERT IGNORE INTO role_permission (role_id, permission_id) VALUES (?, ?)");
        foreach ($permissionIds as $permId) {
            $stmt->execute([$adminRoleId, $permId]);
        }

        // Asignar permisos limitados al rol manager
        $managerRoleId = $this->db->query("SELECT id FROM roles WHERE name = 'manager'")->fetchColumn();
        $managerPermissions = ['users.view', 'users.edit', 'dashboard.view'];
        $stmt = $this->db->prepare("
            INSERT IGNORE INTO role_permission (role_id, permission_id)
            SELECT ?, id FROM permissions WHERE name = ?
        ");
        foreach ($managerPermissions as $perm) {
            $stmt->execute([$managerRoleId, $perm]);
        }

        // Asignar permisos básicos al rol user
        $userRoleId = $this->db->query("SELECT id FROM roles WHERE name = 'user'")->fetchColumn();
        $stmt = $this->db->prepare("
            INSERT IGNORE INTO role_permission (role_id, permission_id)
            SELECT ?, id FROM permissions WHERE name = 'dashboard.view'
        ");
        $stmt->execute([$userRoleId]);
    }

    private function seedAdmin(): void
    {
        $adminRoleId = $this->db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();

        $stmt = $this->db->prepare("
            INSERT IGNORE INTO users (name, email, password, role_id, status)
            VALUES (?, ?, ?, ?, 'active')
        ");

        $stmt->execute([
            'Administrador',
            'admin@admin.com',
            password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]),
            $adminRoleId
        ]);
    }
}
