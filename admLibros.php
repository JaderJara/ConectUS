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

$libros = mysqli_query($conexion, "SELECT * FROM libro ORDER BY id_libro DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar libros - ConectUS</title>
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

            <h1>Administración de libros</h1>
            <p>Desde este módulo puedes registrar y administrar los libros disponibles en ConectUS.</p>
            <p>
                <a class="boton" href="forms/agregarlibro.php">Agregar libro</a>
            </p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Disponibilidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($libros) == 0) { ?>
                            <tr>
                                <td colspan="7">Todavía no hay libros registrados.</td>
                            </tr>
                        <?php } ?>

                        <?php while ($libro = mysqli_fetch_assoc($libros)) { ?>
                            <tr>
                                <td><?php echo (int)$libro["id_libro"]; ?></td>
                                <td><?php echo htmlspecialchars($libro["titulo"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($libro["autor"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($libro["categoria"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int)$libro["cantidad"]; ?></td>
                                <td><?php echo ((int)$libro["disponible"] == 1) ? "Disponible" : "No disponible"; ?></td>
                                <td>
                                    <div class="acciones">
                                        <a class="boton" href="forms/editarlibro.php?id_libro=<?php echo (int)$libro["id_libro"]; ?>">
                                            Editar
                                        </a>

                                        <form action="CRUD/eliminardato.php" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este libro?');">
                                            <input type="hidden" name="id_libro" value="<?php echo (int)$libro["id_libro"]; ?>">
                                            <button class="boton rojo" type="submit">Eliminar</button>
                                        </form>
                                    </div>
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
