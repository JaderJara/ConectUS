<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/seccion.css">
    <style>
        .auth-msg {
            position: relative;
            z-index: 5;
            max-width: 700px;
            margin: 12px auto;
            padding: 12px 18px;
            color: #ffffff;
            background: rgba(20, 20, 20, 0.92);
            border: 1px solid #345b8f;
            border-radius: 10px;
        }

        .auth-msg.error {
            color: #ffe1e1;
            background: #551d1d;
            border-color: #a52222;
        }

        .form-box form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-box input,
        .form-box select {
            margin-bottom: 10px;
        }

        .form-container.active {
            display: flex !important;
        }

        .form-box .submit-btn {
            align-self: center;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="background-image">
        <header>
            <div class="logo">
                <img src="img/escudo.png" alt="Logo ConectUS" class="logo-img">
                <h1>ConectUS</h1>
            </div>
        </header>
        <?php if (isset($_SESSION["mensaje"])) { ?>
                <div class="auth-msg <?php echo (isset($_SESSION["tipo_mensaje"]) && $_SESSION["tipo_mensaje"] == "error") ? "error" : ""; ?>">
                    <?php echo htmlspecialchars($_SESSION["mensaje"], ENT_QUOTES, "UTF-8"); ?>
                </div>
                <?php
                unset($_SESSION["mensaje"]);
                unset($_SESSION["tipo_mensaje"]);
                ?>
            <?php } ?>


        <section class="selection" id="main-selection">
            <h2>Empieza tu aventura en ConectUS</h2>
            

            <div class="selection-buttons">
                <a href="#user-form" class="select-btn student-btn" id="btn-show-user">Usuario</a>
                <a href="#admin-form" class="select-btn teacher-btn" id="btn-show-admin">Administrador</a>
                <a href="#donate-form" class="select-btn teacher-btn" id="btn-show-donate">Donador</a>
            </div>

            <p class="create-account">
                ¿Todavía no tienes cuenta?
                <a href="#create-account" id="link-show-create">Créala aquí</a>
            </p>

        </section>

        <!-- Inicio de sesión de usuario. -->
        <div class="form-container" id="user-form">
            <div class="form-box">
                <a href="#" class="back-arrow">Volver</a>
                <h3>Ingresar como usuario</h3>

                <form action="logica/login.php" method="POST">
                    <input type="hidden" name="rol" value="usuario">

                    <label for="documento-usuario">Documento</label>
                    <input id="documento-usuario" type="text" name="documento" required autocomplete="username">

                    <label for="clave-usuario">Contraseña</label>
                    <input id="clave-usuario" type="password" name="contraseña" required autocomplete="current-password">

                    <button type="submit" class="submit-btn">Ingresar</button>
                </form>
            </div>
        </div>

        <div class="form-container" id="admin-form">
            <div class="form-box">
                <a href="#" class="back-arrow">Volver</a>
                <h3>Ingresar como administrador</h3>

                <form action="logica/login.php" method="POST">
                    <input type="hidden" name="rol" value="administrador">

                    <label for="documento-admin">Documento</label>
                    <input id="documento-admin" type="text" name="documento" required autocomplete="username">

                    <label for="clave-admin">Contraseña</label>
                    <input id="clave-admin" type="password" name="contraseña" required autocomplete="current-password">

                    <button type="submit" class="submit-btn">Ingresar</button>
                </form>
            </div>
        </div>

        <div class="form-container" id="donate-form">
            <div class="form-box">
                <a href="#" class="back-arrow">Volver</a>
                <h3>Ingresar como donador</h3>

                <form action="logica/login.php" method="POST">
                    <input type="hidden" name="rol" value="donador">

                    <label for="documento-donador">Documento</label>
                    <input id="documento-donador" type="text" name="documento" required autocomplete="username">

                    <label for="clave-donador">Contraseña</label>
                    <input id="clave-donador" type="password" name="contraseña" required autocomplete="current-password">

                    <button type="submit" class="submit-btn">Ingresar</button>
                </form>
            </div>
        </div>

        <div class="form-container" id="create-account">
            <div class="form-box">
                <a href="#" class="back-arrow">Volver</a>
                <h3>Crear cuenta</h3>

                <form action="logica/registro.php" method="POST">
                    <label for="registro-nombre">Nombre completo</label>
                    <input id="registro-nombre" type="text" name="nombre" required maxlength="100">

                    <label for="registro-apellido">Apellido</label>
                    <input id="registro-apellido" type="text" name="apellido" maxlength="100">

                    <label for="registro-documento">Documento</label>
                    <input id="registro-documento" type="text" name="documento" required maxlength="50">

                    <label for="registro-correo">Correo electrónico</label>
                    <input id="registro-correo" type="email" name="correo" required maxlength="100">

                    <label for="registro-telefono">Teléfono</label>
                    <input id="registro-telefono" type="text" name="telefono" maxlength="30">

                    <label for="registro-direccion">Dirección</label>
                    <input id="registro-direccion" type="text" name="direccion" maxlength="255">

                    <label for="registro-rol">Tipo de cuenta</label>
                    <select id="registro-rol" name="rol" required>
                        <option value="usuario">Usuario</option>
                        <option value="donador">Donador</option>
                    </select>

                    <label for="registro-clave">Contraseña (mínimo 6 caracteres)</label>
                    <input id="registro-clave" type="password" name="contraseña" minlength="6" required autocomplete="new-password">

                    <button type="submit" class="submit-btn">Crear cuenta</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const seleccion = document.getElementById('main-selection');
        const formularios = [
            'user-form',
            'admin-form',
            'donate-form',
            'create-account'
        ].map(function (id) {
            return document.getElementById(id);
        });

        function mostrarFormulario(id) {
            seleccion.style.display = 'none';

            formularios.forEach(function (formulario) {
                formulario.classList.toggle('active', formulario.id === id);
            });
        }

        function volverSeleccion() {
            formularios.forEach(function (formulario) {
                formulario.classList.remove('active');
            });

            seleccion.style.display = 'block';
        }

        document.getElementById('btn-show-user').addEventListener('click', function (evento) {
            evento.preventDefault();
            mostrarFormulario('user-form');
        });

        document.getElementById('btn-show-admin').addEventListener('click', function (evento) {
            evento.preventDefault();
            mostrarFormulario('admin-form');
        });

        document.getElementById('btn-show-donate').addEventListener('click', function (evento) {
            evento.preventDefault();
            mostrarFormulario('donate-form');
        });

        document.getElementById('link-show-create').addEventListener('click', function (evento) {
            evento.preventDefault();
            mostrarFormulario('create-account');
        });

        document.querySelectorAll('.back-arrow').forEach(function (enlace) {
            enlace.addEventListener('click', function (evento) {
                evento.preventDefault();
                volverSeleccion();
            });
        });
    </script>
</body>
</html>
