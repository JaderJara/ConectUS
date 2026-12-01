<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: seccion.php");
    exit();
};

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "donador") {
    header("Location: seccion.php");
    exit();
}

$id_donador = (int)$_SESSION["id_donador"];
$consulta = mysqli_query($conexion, "SELECT * FROM donadores WHERE id_donador = $id_donador LIMIT 1");
$donador = mysqli_fetch_assoc($consulta);

if (!$donador) {
    session_destroy();
    header("Location: seccion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donaciones - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/donaciones.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <?php include("includes/mensaje.php"); ?>

            <h1>Donaciones de libros</h1>
            <p>
                Desde este módulo puedes registrar un libro que deseas donar a ConectUS.
                La solicitud quedará pendiente hasta que el administrador revise su información y estado físico.
            </p>

            <div class="tarjetas">
                <article class="tarjeta">
                    <h2>Datos del donador</h2>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($donador["nombre"], ENT_QUOTES, "UTF-8"); ?></p>
                    <p><strong>Documento:</strong> <?php echo htmlspecialchars($donador["documento"], ENT_QUOTES, "UTF-8"); ?></p>
                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($donador["telefono"], ENT_QUOTES, "UTF-8"); ?></p>
                    <p><strong>Dirección:</strong> <?php echo htmlspecialchars($donador["direccion"], ENT_QUOTES, "UTF-8"); ?></p>
                </article>
            </div>

            <div class="acciones">
                <a class="boton" href="forms/agregardonacion.php">Registrar una donación</a>
                <a class="boton gris" href="misDonaciones.php">Ver mis donaciones</a>
            </div>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
