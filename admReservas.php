<?php
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: seccion.php");
    exit();
}

include("config/conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: seccion.php");
    exit();
}

$sql = "SELECT
            r.*,
            u.nombre AS nombre_usuario,
            u.documento,
            l.titulo
        FROM reservas r
        LEFT JOIN usuario u ON r.id_usuario = u.id_usuario
        INNER JOIN libro l ON r.id_libro = l.id_libro
        ORDER BY r.id_reserva DESC";

$reservas = mysqli_query($conexion, $sql);
$estados = array("Pendiente", "Reservado", "Entregado", "Vencido", "Devuelto", "Cancelado");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar reservas - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/adm.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <?php include("includes/mensaje.php"); ?>

            <h1>Administración de reservas</h1>
            <p>Consulta las solicitudes y actualiza el estado de cada préstamo.</p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Libro</th>
                            <th>Fecha de reserva</th>
                            <th>Fecha de devolución</th>
                            <th>Estado actual</th>
                            <th>Actualizar estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($reservas) == 0) { ?>
                            <tr><td colspan="7">No hay reservas registradas.</td></tr>
                        <?php } ?>

                        <?php while ($reserva = mysqli_fetch_assoc($reservas)) { ?>
                            <tr>
                                <td><?php echo (int)$reserva["id_reserva"]; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($reserva["nombre_usuario"] ?? "Usuario eliminado", ENT_QUOTES, "UTF-8"); ?><br>
                                    <small><?php echo htmlspecialchars($reserva["documento"] ?? "", ENT_QUOTES, "UTF-8"); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($reserva["titulo"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($reserva["fecha_reserva"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($reserva["fecha_devolucion"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($reserva["estado"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <form action="CRUD/estado_reserva.php" method="POST" class="formulario">
                                        <input type="hidden" name="id_reserva" value="<?php echo (int)$reserva["id_reserva"]; ?>">

                                        <label>
                                            Estado
                                            <select name="estado" required>
                                                <?php foreach ($estados as $estado) { ?>
                                                    <option value="<?php echo $estado; ?>" <?php echo ($reserva["estado"] == $estado) ? "selected" : ""; ?>>
                                                        <?php echo $estado; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </label>

                                        <button class="boton" type="submit">Guardar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
