<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../seccion.php");
    exit();
}

$rol = $_SESSION["rol"];

if ($rol == "usuario") {
    $tabla = "usuario";
    $campo_id = "id_usuario";
} elseif ($rol == "donador") {
    $tabla = "donadores";
    $campo_id = "id_donador";
} else {
    $tabla = "administrador";
    $campo_id = "id_admin";
}

$id = (int)$_SESSION[$campo_id];
$consulta = mysqli_query($conexion, "SELECT * FROM $tabla WHERE $campo_id = $id LIMIT 1");
$perfil = mysqli_fetch_assoc($consulta);

if (!$perfil) {
    header("Location: ../perfil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/perfil.css">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Editar mi perfil</h1>

            <form action="../CRUD/editarperfil.php" method="POST" enctype="multipart/form-data" class="formulario">
                <label>
                    Nombre
                    <input type="text" name="nombre" maxlength="100" value="<?php echo htmlspecialchars($perfil["nombre"], ENT_QUOTES, "UTF-8"); ?>" required>
                </label>

                <?php if ($rol == "usuario") { ?>
                    <label>
                        Apellido
                        <input type="text" name="apellido" maxlength="100" value="<?php echo htmlspecialchars($perfil["apellido"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </label>
                <?php } ?>

                <label>
                    Correo
                    <input type="email" name="correo" maxlength="100" value="<?php echo htmlspecialchars($perfil["correo"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Teléfono
                    <input type="text" name="telefono" maxlength="30" value="<?php echo htmlspecialchars($perfil["telefono"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <?php if ($rol != "administrador") { ?>
                    <label>
                        Dirección
                        <input type="text" name="direccion" maxlength="255" value="<?php echo htmlspecialchars($perfil["direccion"], ENT_QUOTES, "UTF-8"); ?>">
                    </label>
                <?php } ?>

                <?php if ($rol == "usuario") { ?>
                    <label>
                        Foto de perfil
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp,image/gif">
                    </label>
                <?php } ?>

                <label>
                    Nueva contraseña
                    <input type="password" name="contraseña" minlength="6" autocomplete="new-password">
                    <small class="nota">Déjala vacía si deseas conservar la contraseña actual.</small>
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Guardar cambios</button>
                    <a class="boton gris" href="../perfil.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
