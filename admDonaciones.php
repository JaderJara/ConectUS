<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: seccion.php");
    exit();
}

$sql = "SELECT * FROM donacion_libro ORDER BY id_donacion DESC";
$donaciones = mysqli_query($conexion, $sql);
$estados = array("Pendiente", "Aprobado", "Rechazado");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar donaciones - ConectUS</title>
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

            <h1>Administración de donaciones</h1>
            <p>
                Revisa la información de cada libro donado. Cuando apruebes una solicitud,
                el sistema creará el libro en el catálogo y lo vinculará con la donación.
            </p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Donador</th>
                            <th>Libro</th>
                            <th>Detalles</th>
                            <th>Estado</th>
                            <th>Revisión</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($donaciones) == 0) { ?>
                            <tr><td colspan="5">No se han recibido donaciones.</td></tr>
                        <?php } ?>

                        <?php while ($donacion = mysqli_fetch_assoc($donaciones)) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars(trim($donacion["nombres"] . " " . $donacion["apellidos"]), ENT_QUOTES, "UTF-8"); ?><br>
                                    Documento: <?php echo htmlspecialchars($donacion["documento"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Teléfono: <?php echo htmlspecialchars($donacion["telefono"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Correo: <?php echo htmlspecialchars($donacion["correo"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Dirección: <?php echo htmlspecialchars($donacion["direccion"], ENT_QUOTES, "UTF-8"); ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($donacion["titulo"], ENT_QUOTES, "UTF-8"); ?></strong><br>
                                    Autor: <?php echo htmlspecialchars($donacion["autor"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Editorial: <?php echo htmlspecialchars($donacion["editorial"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Año: <?php echo htmlspecialchars($donacion["anio_publicacion"], ENT_QUOTES, "UTF-8"); ?>
                                    <?php if (!empty($donacion["imagen"])) { ?>
                                        <br><a href="<?php echo htmlspecialchars($donacion["imagen"], ENT_QUOTES, "UTF-8"); ?>" target="_blank" rel="noopener">Ver portada</a>
                                    <?php } ?>
                                </td>
                                <td>
                                    Cantidad: <?php echo (int)$donacion["cantidad"]; ?><br>
                                    Categoría: <?php echo htmlspecialchars($donacion["categoria"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Idioma: <?php echo htmlspecialchars($donacion["idioma"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Estado físico: <?php echo htmlspecialchars($donacion["estado_fisico_decl"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Solicitud: <?php echo htmlspecialchars($donacion["fecha_solicitud"], ENT_QUOTES, "UTF-8"); ?><br>
                                    Fecha límite: <?php echo htmlspecialchars($donacion["fecha_limite_entrega"], ENT_QUOTES, "UTF-8"); ?>
                                </td>
                                <td><?php echo htmlspecialchars($donacion["estado_inspeccion"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <form action="CRUD/estado_donacion.php" method="POST" class="formulario">
                                        <input type="hidden" name="id_donacion" value="<?php echo (int)$donacion["id_donacion"]; ?>">

                                        <label>
                                            Estado de inspección
                                            <select name="estado_inspeccion" required>
                                                <?php foreach ($estados as $estado) { ?>
                                                    <option value="<?php echo $estado; ?>" <?php echo ($donacion["estado_inspeccion"] == $estado) ? "selected" : ""; ?>>
                                                        <?php echo $estado; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </label>

                                        <label>
                                            Observaciones
                                            <textarea name="observaciones"><?php echo htmlspecialchars($donacion["observaciones"], ENT_QUOTES, "UTF-8"); ?></textarea>
                                        </label>

                                        <label>
                                            Código de evaluador
                                            <input type="text" name="codigo_evaluador" value="<?php echo htmlspecialchars($donacion["codigo_evaluador"], ENT_QUOTES, "UTF-8"); ?>">
                                        </label>

                                        <button class="boton" type="submit">Guardar revisión</button>

                                        <?php if (!empty($donacion["id_libro_generado"])) { ?>
                                            <p class="nota">Libro creado en el catálogo: #<?php echo (int)$donacion["id_libro_generado"]; ?></p>
                                        <?php } ?>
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
