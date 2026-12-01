<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

$id_donador = isset($_GET["id_donador"]) ? (int)$_GET["id_donador"] : 0;
$consulta = mysqli_prepare($conexion, "SELECT * FROM donadores WHERE id_donador = ? LIMIT 1");
mysqli_stmt_bind_param($consulta, "i", $id_donador);
mysqli_stmt_execute($consulta);
$donador = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));

if (!$donador) {
    header("Location: ../admUsuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar donador - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Editar donador</h1>

            <form action="../CRUD/editardonador.php" method="POST" class="formulario">
                <input type="hidden" name="id_donador" value="<?php echo (int)$donador["id_donador"]; ?>">

                <label>
                    Nombre
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($donador["nombre"], ENT_QUOTES, "UTF-8"); ?>" required>
                </label>

                <label>
                    Documento
                    <input type="text" value="<?php echo htmlspecialchars($donador["documento"], ENT_QUOTES, "UTF-8"); ?>" disabled>
                </label>

                <label>
                    Correo
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($donador["correo"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Teléfono
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($donador["telefono"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Dirección
                    <input type="text" name="direccion" value="<?php echo htmlspecialchars($donador["direccion"], ENT_QUOTES, "UTF-8"); ?>">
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
