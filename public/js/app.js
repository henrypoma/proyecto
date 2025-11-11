// Validación de formularios
document.addEventListener('DOMContentLoaded', function() {

    // Validación del formulario de login
    const loginForm = document.querySelector('form[action*="login.php"]');
    if (loginForm && !loginForm.querySelector('input[name="csrf_token"]').closest('form').action.includes('dashboard')) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                alert('Por favor, completa todos los campos');
                return false;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                alert('Por favor, ingresa un correo electrónico válido');
                return false;
            }
        });
    }

    // Validación del formulario de registro
    const registerForm = document.querySelector('form[action*="register.php"]');
    if (registerForm && !registerForm.action.includes('dashboard')) {
        registerForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirm').value;

            if (!name || !email || !password || !passwordConfirm) {
                e.preventDefault();
                alert('Por favor, completa todos los campos');
                return false;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                alert('Por favor, ingresa un correo electrónico válido');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('La contraseña debe tener al menos 6 caracteres');
                return false;
            }

            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Las contraseñas no coinciden');
                return false;
            }
        });
    }

    // Validación del formulario de crear usuario
    const createUserForm = document.getElementById('createUserForm');
    if (createUserForm) {
        createUserForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const roleId = document.getElementById('role_id').value;

            if (!name || !email || !password || !roleId) {
                e.preventDefault();
                alert('Por favor, completa todos los campos obligatorios');
                return false;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                alert('Por favor, ingresa un correo electrónico válido');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('La contraseña debe tener al menos 6 caracteres');
                return false;
            }
        });
    }

    // Auto-cerrar alertas después de 5 segundos
    const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});

// Función para validar email
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Función para confirmar acciones
function confirmAction(message) {
    return confirm(message);
}

// Cerrar modal presionando ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('deleteModal');
        if (modal && !modal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    }
});
