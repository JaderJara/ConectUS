<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "usuario") {
    header("Location: seccion.php");
    exit();
}

$libros = mysqli_query(
    $conexion,
    "SELECT id_libro, titulo, autor
     FROM libro
     WHERE disponible = 1 AND cantidad > 0
     ORDER BY titulo"
);

$id_libro_seleccionado = isset($_GET["id_libro"]) ? (int)$_GET["id_libro"] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar reserva - ConectUS</title>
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

            <h1>Registrar una nueva reserva</h1>
            <p>
                Selecciona el libro que deseas reservar. La solicitud quedará pendiente hasta que
                el administrador la revise. El préstamo puede ser de máximo 8 días.
            </p>

            <?php if (mysqli_num_rows($libros) == 0) { ?>
                <p>No hay libros disponibles para reservar en este momento.</p>
            <?php } else { ?>
                <form action="CRUD/crear_reserva.php" method="POST" class="formulario">
                    <label>
                        Libro
                        <select name="id_libro" required>
                            <option value="">Selecciona un libro disponible</option>

                            <?php while ($libro = mysqli_fetch_assoc($libros)) { ?>
                                <option
                                    value="<?php echo (int)$libro["id_libro"]; ?>"
                                    <?php echo ($id_libro_seleccionado == (int)$libro["id_libro"]) ? "selected" : ""; ?>
                                >
                                    <?php echo htmlspecialchars($libro["titulo"] . " - " . $libro["autor"], ENT_QUOTES, "UTF-8"); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </label>

                    <label>
                        Días de préstamo
                        <select name="dias_prestamo" required>
                            <option value="8" selected>8 días</option>
                            <option value="7">7 días</option>
                            <option value="5">5 días</option>
                            <option value="3">3 días</option>
                            <option value="1">1 día</option>
                        </select>
                    </label>

                    <label>
                        Comentarios (opcional)
                        <textarea name="comentarios" placeholder="Escribe alguna observación si es necesario."></textarea>
                    </label>

                    <div class="acciones">
                        <button class="boton" type="submit">Enviar solicitud</button>
                        <a class="boton gris" href="misReservas.php">Consultar mis reservas</a>
                    </div>
                </form>
            <?php } ?>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
