<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

$id_usuario = isset($_GET["id_usuario"]) ? (int)$_GET["id_usuario"] : 0;
$consulta = mysqli_prepare($conexion, "SELECT * FROM usuario WHERE id_usuario = ? LIMIT 1");
mysqli_stmt_bind_param($consulta, "i", $id_usuario);
mysqli_stmt_execute($consulta);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));

if (!$usuario) {
    header("Location: ../admUsuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Editar usuario</h1>

            <form action="../CRUD/editarusuario.php" method="POST" class="formulario">
                <input type="hidden" name="id_usuario" value="<?php echo (int)$usuario["id_usuario"]; ?>">

                <label>
                    Nombre
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario["nombre"], ENT_QUOTES, "UTF-8"); ?>" required>
                </label>

                <label>
                    Apellido
                    <input type="text" name="apellido" value="<?php echo htmlspecialchars($usuario["apellido"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Documento
                    <input type="text" value="<?php echo htmlspecialchars($usuario["documento"], ENT_QUOTES, "UTF-8"); ?>" disabled>
                </label>

                <label>
                    Correo
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario["correo"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Teléfono
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario["telefono"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Dirección
                    <input type="text" name="direccion" value="<?php echo htmlspecialchars($usuario["direccion"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Nueva contraseña (opcional)
                    <input type="password" name="contraseña" minlength="6" autocomplete="new-password">
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Guardar cambios</button>
                    <a class="boton gris" href="../admUsuarios.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
