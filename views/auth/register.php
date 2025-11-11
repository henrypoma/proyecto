<?php ob_start(); ?>

<div class="bg-white rounded-lg shadow-xl p-8">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Registrarse</h2>
        <p class="text-gray-600 mt-2">Crea tu cuenta</p>
    </div>

    <form method="POST" action="<?= url('register.php') ?>">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-user mr-2"></i>Nombre Completo
            </label>
            <input type="text"
                   id="name"
                   name="name"
                   required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Juan Pérez">
        </div>

        <div class="mb-4">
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

        <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Contraseña
            </label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   minlength="6"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="••••••••">
        </div>

        <div class="mb-6">
            <label for="password_confirm" class="block text-gray-700 text-sm font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Confirmar Contraseña
            </label>
            <input type="password"
                   id="password_confirm"
                   name="password_confirm"
                   required
                   minlength="6"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="••••••••">
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200 transform hover:scale-105">
            <i class="fas fa-user-plus mr-2"></i>Registrarse
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-gray-600">
            ¿Ya tienes cuenta?
            <a href="<?= url('login.php') ?>" class="text-blue-600 hover:text-blue-700 font-semibold">
                Iniciar Sesión
            </a>
        </p>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Registrarse'; ?>
<?php require __DIR__ . '/../layouts/guest.php'; ?>
