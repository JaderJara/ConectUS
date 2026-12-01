<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}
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
            <h1>Crear usuario o donador</h1>

            <form action="../CRUD/insertarusuario.php" method="POST" class="formulario">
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
                    Correo
                    <input type="email" name="correo" maxlength="100">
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
                    Contraseña
                    <input type="password" name="contraseña" minlength="6" required>
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Crear cuenta</button>
                    <a class="boton gris" href="../admUsuarios.php">Regresar</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
