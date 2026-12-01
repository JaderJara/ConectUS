<?php
include("../config/conexion.php");
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <?php include("../includes/mensaje.php"); ?>

            <h1>Crear una cuenta</h1>
            <p>Regístrate como usuario o donador para comenzar a utilizar ConectUS.</p>

            <form action="../logica/registro.php" method="POST" class="formulario">
                <label>
                    Tipo de cuenta
                    <select name="rol" required>
                        <option value="usuario">Usuario</option>
                        <option value="donador">Donador</option>
                    </select>
                </label>

                <label>
                    Nombre
                    <input type="text" name="nombre" maxlength="100" required>
                </label>

                <label>
                    Apellido (solo usuario)
                    <input type="text" name="apellido" maxlength="100">
                </label>

                <label>
                    Documento
                    <input type="text" name="documento" maxlength="50" required>
                </label>

                <label>
                    Correo electrónico
                    <input type="email" name="correo" maxlength="100" required>
                </label>

                <label>
                    Teléfono
                    <input type="text" name="telefono" maxlength="30">
                </label>

                <label>
                    Dirección
                    <input type="text" name="direccion" maxlength="255">
                </label>

                <label>
                    Contraseña (mínimo 6 caracteres)
                    <input type="password" name="contraseña" minlength="6" required autocomplete="new-password">
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Crear cuenta</button>
                    <a class="boton gris" href="../seccion.php">Volver a acceso</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
