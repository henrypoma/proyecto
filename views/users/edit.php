<?php ob_start(); ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Editar Usuario</h1>
    <p class="text-gray-600 mt-2">Modifica la información del usuario</p>
</div>

<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
    <form method="POST" action="<?= url('dashboard/users/edit.php?id=' . $user['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-user mr-2"></i>Nombre Completo *
            </label>
            <input type="text"
                   id="name"
                   name="name"
                   required
                   value="<?= e($user['name']) ?>"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Juan Pérez">
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-envelope mr-2"></i>Correo Electrónico *
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   required
                   value="<?= e($user['email']) ?>"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="correo@ejemplo.com">
        </div>

        <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Nueva Contraseña
            </label>
            <input type="password"
                   id="password"
                   name="password"
                   minlength="6"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="••••••••">
            <p class="text-xs text-gray-500 mt-1">Dejar en blanco para mantener la contraseña actual</p>
        </div>

        <div class="mb-4">
            <label for="role_id" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-user-tag mr-2"></i>Rol *
            </label>
            <select id="role_id"
                    name="role_id"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>" <?= $role['id'] == $user['role_id'] ? 'selected' : '' ?>>
                        <?= e(ucfirst($role['name'])) ?> - <?= e($role['description']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-6">
            <label for="status" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-toggle-on mr-2"></i>Estado *
            </label>
            <select id="status"
                    name="status"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Activo</option>
                <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="<?= url('dashboard/users/index.php') ?>" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-semibold transition">
                <i class="fas fa-times mr-2"></i>Cancelar
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                <i class="fas fa-save mr-2"></i>Actualizar Usuario
            </button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Editar Usuario'; ?>
<?php require __DIR__ . '/../layouts/dashboard.php'; ?>
