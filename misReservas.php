<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "usuario") {
    header("Location: seccion.php");
    exit();
}

$id_usuario = (int)$_SESSION["id_usuario"];
$sql = "SELECT r.*, l.titulo, l.autor
        FROM reservas r
        INNER JOIN libro l ON r.id_libro = l.id_libro
        WHERE r.id_usuario = $id_usuario
        ORDER BY r.id_reserva DESC";

$reservas = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis reservas - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/reservas.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <?php include("includes/mensaje.php"); ?>

            <h1>Mis reservas</h1>
            <p>Consulta las reservas que has solicitado y cancela las que todavía no han sido procesadas.</p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Fecha de reserva</th>
                            <th>Días</th>
                            <th>Fecha de devolución</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($reservas) == 0) { ?>
                            <tr><td colspan="7">Todavía no tienes reservas.</td></tr>
                        <?php } ?>

                        <?php while ($reserva = mysqli_fetch_assoc($reservas)) { ?>
                            <tr>
                                <td><?php echo (int)$reserva["id_reserva"]; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($reserva["titulo"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <small><?php echo htmlspecialchars($reserva["autor"], ENT_QUOTES, "UTF-8"); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($reserva["fecha_reserva"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int)$reserva["dias_prestamo"]; ?></td>
                                <td><?php echo htmlspecialchars($reserva["fecha_devolucion"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($reserva["estado"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <?php if (in_array($reserva["estado"], array("Pendiente", "Reservado"), true)) { ?>
                                        <form action="CRUD/cancelar_reserva.php" method="POST" onsubmit="return confirm('¿Cancelar esta reserva?');">
                                            <input type="hidden" name="id_reserva" value="<?php echo (int)$reserva["id_reserva"]; ?>">
                                            <button class="boton rojo" type="submit">Cancelar</button>
                                        </form>
                                    <?php } else { ?>
                                        —
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <p class="mt"><a class="boton" href="reservas.php">Solicitar otra reserva</a></p>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
