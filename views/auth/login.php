<?php ob_start(); ?>

<div class="bg-white rounded-lg shadow-xl p-8">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Iniciar Sesión</h2>
        <p class="text-gray-600 mt-2">Bienvenido de nuevo</p>
    </div>

    <form method="POST" action="<?= url('login.php') ?>">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-6">
            <label for="email" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-envelope mr-2"></i>Correo Electrónico
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="correo@ejemplo.com">
        </div>

        <div class="mb-6">
            <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Contraseña
            </label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="••••••••">
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200 transform hover:scale-105">
            <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-gray-600">
            ¿No tienes cuenta?
            <a href="<?= url('register.php') ?>" class="text-blue-600 hover:text-blue-700 font-semibold">
                Registrarse
            </a>
        </p>
    </div>

    <div class="mt-6 pt-6 border-t border-gray-200">
        <p class="text-sm text-gray-500 text-center">
            <strong>Credenciales de prueba:</strong><br>
            Email: admin@admin.com<br>
            Password: admin123
        </p>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Iniciar Sesión'; ?>
<?php require __DIR__ . '/../layouts/guest.php'; ?>
