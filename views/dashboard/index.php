<?php ob_start(); ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">Bienvenido, <?= e(user()['name']) ?></p>
</div>

<!-- Estadísticas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Usuarios</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $totalUsers ?></h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Administradores</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $adminCount ?></h3>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-red-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Gestores</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $managerCount ?></h3>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-tie text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Usuarios Regulares</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?= $userCount ?></h3>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Información del Usuario -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-user-circle mr-2"></i>Información del Perfil
        </h2>
        <div class="space-y-3">
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-600 font-medium">Nombre:</span>
                <span class="text-gray-800"><?= e(user()['name']) ?></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-600 font-medium">Email:</span>
                <span class="text-gray-800"><?= e(user()['email']) ?></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-600 font-medium">Rol:</span>
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                    <?= user()['role'] === 'admin' ? 'bg-red-100 text-red-800' : '' ?>
                    <?= user()['role'] === 'manager' ? 'bg-yellow-100 text-yellow-800' : '' ?>
                    <?= user()['role'] === 'user' ? 'bg-green-100 text-green-800' : '' ?>">
                    <?= e(ucfirst(user()['role'])) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-shield-alt mr-2"></i>Permisos
        </h2>
        <div class="space-y-2">
            <?php foreach (user()['permissions'] as $permission): ?>
                <div class="flex items-center text-sm">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-gray-700"><?= e($permission) ?></span>
                </div>
            <?php endforeach; ?>

            <?php if (empty(user()['permissions'])): ?>
                <p class="text-gray-500 text-sm">No tienes permisos asignados</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Dashboard'; ?>
<?php require __DIR__ . '/../layouts/dashboard.php'; ?>
