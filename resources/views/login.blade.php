<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Acceso al Sistema</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <!-- Precarga de fuentes y ahora también los SVG -->
    <link rel="preload" href="{{ asset('fonts/figtree/Figtree-VariableFont_wght.ttf') }}" as="font" type="font/ttf"
        crossorigin>
    <link rel="preload" href="{{ asset('fonts/figtree/Figtree-Italic-VariableFont_wght.ttf') }}" as="font"
        type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('assets/svg/eye-open.svg') }}" as="image" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/svg/eye-closed.svg') }}" as="image" type="image/svg+xml">

</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1 class="italic">Bienvenido</h1>
        </div>

        <form class="login-form" method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label for="username">Nombre de usuario</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    placeholder="Ingresa tu usuario">

                @error('username')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group password-container">
                <label for="password">Contraseña</label>
                <div class="password-input-wrapper">
                    <input id="password" type="password" name="password" required placeholder="Ingresa tu contraseña">
                    <button type="button" class="toggle-password" aria-label="Mostrar contraseña">
                        <img src="{{ asset('assets/svg/eye-open.svg') }}" alt="Mostrar contraseña"
                            class="eye-icon eye-open">
                        <img src="{{ asset('assets/svg/eye-closed.svg') }}" alt="Ocultar contraseña"
                            class="eye-icon eye-closed" style="display: none;">
                    </button>
                </div>

                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="login-btn">Iniciar Sesión</button>
            <a href="#" id="forgot-password-link">Olvidaste la contraseña?</a>
            @if ($errors->any())
                <div class="form-error italic">
                    Usuario o contraseña incorrectos. Inténtalo de nuevo.
                </div>
            @endif
        </form>
    </div>

    <!-- Modal para recuperación de contraseña -->
    <div id="forgot-password-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="italic">Recuperar Contraseña</h2>
                <button class="close-modal">&times;</button>
            </div>

            <div class="modal-body">
                <!-- Formulario oculto que se enviará por POST -->
                <form id="hidden-forgot-form" method="POST" action="{{ route('forgot_password.post') }}"
                    class="hidden-form">
                    @csrf
                    <input type="text" name="username" id="hidden-username">
                    <input type="password" name="master_password" id="hidden-master-password">
                    <button type="submit" id="hidden-submit-btn"></button>
                </form>

                <!-- Formulario visible en el modal -->
                <div id="forgot-password-form">
                    <div class="form-group">
                        <label for="recovery-username">Nombre de usuario</label>
                        <input id="recovery-username" name="username" type="text" required
                            placeholder="Ingresa tu usuario">
                    </div>

                    <div class="form-group password-container">
                        <label for="master-password">Contraseña maestra</label>
                        <div class="password-input-wrapper">
                            <input id="master-password" name="master_password" type="password" required
                                placeholder="Ingresa la contraseña maestra">
                            <button type="button" class="toggle-password" aria-label="Mostrar contraseña">
                                <img src="{{ asset('assets/svg/eye-open.svg') }}" alt="Mostrar contraseña"
                                    class="eye-icon eye-open">
                                <img src="{{ asset('assets/svg/eye-closed.svg') }}" alt="Ocultar contraseña"
                                    class="eye-icon eye-closed" style="display: none;">
                            </button>
                        </div>
                    </div>

                    <button type="button" id="modal-submit-btn" class="login-btn">Recuperar Contraseña</button>
                </div>

                <div id="modal-message" class="modal-message"></div>

                <div class="modal-footer">
                    <p>Contacta al administrador si no recuerdas la contraseña maestra.</p>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/bootstrap/sweetalert.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            @if (session('success'))
                showToast('success', '{{ session('success') }}');
            @endif

            @if (session('error'))
                showToast('error', '{{ session('error') }}');
            @endif

            @if ($errors->any())
                showToast('error', `{!! implode('<br>', $errors->all()) !!}`);
            @endif

            // Función para mostrar toast
            function showToast(icon, message) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });

                Toast.fire({
                    icon: icon,
                    title: message,
                    showCloseButton: true
                });
            }

            // Toggle password visibility para el login
            const togglePassword = document.querySelector('.toggle-password');
            const password = document.querySelector('#password');
            const eyeOpen = document.querySelector('.eye-open');
            const eyeClosed = document.querySelector('.eye-closed');

            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    // Cambiar el tipo de input
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    // Alternar visibilidad de los íconos
                    if (type === 'password') {
                        eyeOpen.style.display = 'block';
                        eyeClosed.style.display = 'none';
                    } else {
                        eyeOpen.style.display = 'none';
                        eyeClosed.style.display = 'block';
                    }
                });
            }

            // Modal functionality
            const modal = document.getElementById('forgot-password-modal');
            const forgotPasswordLink = document.getElementById('forgot-password-link');
            const closeModal = document.querySelector('.close-modal');
            const modalSubmitBtn = document.getElementById('modal-submit-btn');
            const modalMessage = document.getElementById('modal-message');

            // Formularios
            const visibleForm = document.getElementById('forgot-password-form');
            const hiddenForm = document.getElementById('hidden-forgot-form');
            const hiddenUsername = document.getElementById('hidden-username');
            const hiddenMasterPassword = document.getElementById('hidden-master-password');
            const hiddenSubmitBtn = document.getElementById('hidden-submit-btn');

            // Toggle password visibility para el modal
            const modalTogglePassword = document.querySelectorAll('.modal .toggle-password');
            if (modalTogglePassword) {
                modalTogglePassword.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const input = this.parentElement.querySelector('input');
                        const eyeOpen = this.querySelector('.eye-open');
                        const eyeClosed = this.querySelector('.eye-closed');

                        // Cambiar el tipo de input
                        const type = input.getAttribute('type') === 'password' ? 'text' :
                            'password';
                        input.setAttribute('type', type);

                        // Alternar visibilidad de los íconos
                        if (type === 'password') {
                            eyeOpen.style.display = 'block';
                            eyeClosed.style.display = 'none';
                        } else {
                            eyeOpen.style.display = 'none';
                            eyeClosed.style.display = 'block';
                        }
                    });
                });
            }

            // Abrir modal al hacer clic en el enlace
            if (forgotPasswordLink) {
                forgotPasswordLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    modal.style.display = 'block';
                    // Limpiar formularios al abrir
                    document.getElementById('recovery-username').value = '';
                    document.getElementById('master-password').value = '';
                    modalMessage.className = 'modal-message';
                    modalMessage.textContent = '';
                });
            }

            // Cerrar modal al hacer clic en la X
            if (closeModal) {
                closeModal.addEventListener('click', function() {
                    modal.style.display = 'none';
                });
            }

            // Cerrar modal al hacer clic fuera del contenido
            window.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });

            // Manejar envío del formulario de recuperación
            if (modalSubmitBtn) {
                modalSubmitBtn.addEventListener('click', function() {
                    const username = document.getElementById('recovery-username').value;
                    const masterPassword = document.getElementById('master-password').value;

                    if (!username || !masterPassword) {
                        modalMessage.textContent = 'Por favor, completa todos los campos.';
                        modalMessage.className = 'modal-message error';
                        return;
                    }

                    // Mostrar mensaje de procesamiento
                    modalMessage.textContent = 'Procesando solicitud...';
                    modalMessage.className = 'modal-message';

                    // Llenar el formulario oculto con los datos
                    hiddenUsername.value = username;
                    hiddenMasterPassword.value = masterPassword;

                    // Enviar el formulario oculto
                    hiddenSubmitBtn.click();
                });
            }

            // Manejar la respuesta del servidor si hay un mensaje en la sesión
            @if (session('forgot_password_success'))
                mostrarMensajeModal('{{ session('forgot_password_success') }}', 'success');
                modal.style.display = 'block';
            @endif

            @if (session('forgot_password_error'))
                mostrarMensajeModal('{{ session('forgot_password_error') }}', 'error');
                modal.style.display = 'block';
            @endif

            function mostrarMensajeModal(mensaje, tipo) {
                modalMessage.textContent = mensaje;
                modalMessage.className = 'modal-message ' + tipo;

                // Ocultar el formulario visible si es un mensaje de éxito
                if (tipo === 'success') {
                    visibleForm.style.display = 'none';

                    // Cerrar automáticamente después de 3 segundos
                    setTimeout(() => {
                        modal.style.display = 'none';
                        visibleForm.style.display = 'block';
                    }, 3000);
                }
            }
        });
    </script>
</body>

</html>
