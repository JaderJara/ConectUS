<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "donador") {
    header("Location: seccion.php");
    exit();
}

$id_donador = (int)$_SESSION["id_donador"];
$sql = "SELECT * FROM donacion_libro WHERE id_donador = $id_donador ORDER BY id_donacion DESC";
$donaciones = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis donaciones - ConectUS</title>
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

            <h1>Mis donaciones</h1>
            <p>Consulta el estado de revisión y las observaciones de los libros que has registrado.</p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Cantidad</th>
                            <th>Solicitud</th>
                            <th>Fecha límite</th>
                            <th>Estado</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($donaciones) == 0) { ?>
                            <tr><td colspan="7">Todavía no has registrado donaciones.</td></tr>
                        <?php } ?>

                        <?php while ($donacion = mysqli_fetch_assoc($donaciones)) { ?>
                            <tr>
                                <td><?php echo (int)$donacion["id_donacion"]; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($donacion["titulo"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <small><?php echo htmlspecialchars($donacion["autor"], ENT_QUOTES, "UTF-8"); ?></small>
                                </td>
                                <td><?php echo (int)$donacion["cantidad"]; ?></td>
                                <td><?php echo htmlspecialchars($donacion["fecha_solicitud"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donacion["fecha_limite_entrega"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donacion["estado_inspeccion"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donacion["observaciones"] ?: "Pendiente de revisión", ENT_QUOTES, "UTF-8"); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <p class="mt">
                <a class="boton" href="forms/agregardonacion.php">Registrar otra donación</a>
            </p>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
