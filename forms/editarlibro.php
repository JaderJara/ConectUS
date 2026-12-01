<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

$id_libro = isset($_GET["id_libro"]) ? (int)$_GET["id_libro"] : 0;

$consulta = mysqli_prepare($conexion, "SELECT * FROM libro WHERE id_libro = ? LIMIT 1");
mysqli_stmt_bind_param($consulta, "i", $id_libro);
mysqli_stmt_execute($consulta);
$libro = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));

if (!$libro) {
    header("Location: ../admLibros.php");
    exit();
}

$categorias = array(
    "Novela", "Ciencia Ficcion", "Fantasia", "Terror", "Romance", "Misterio",
    "Aventura", "Biografia", "Historia", "Poesia", "Drama", "Infantil",
    "Juvenil", "Educativo", "Tecnologia", "Programacion", "Ciencia",
    "Filosofia", "Psicologia", "Arte", "Religion", "Autoayuda", "Salud",
    "Negocios", "Economia"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar libro - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Editar libro</h1>
            <p>Modifica los datos del libro. Si no seleccionas otra portada, se conserva la actual.</p>

            <?php if (!empty($libro["imagen"])) { ?>
                <p>
                    <img class="portada" src="../<?php echo htmlspecialchars($libro["imagen"], ENT_QUOTES, "UTF-8"); ?>" alt="Portada actual">
                </p>
            <?php } ?>

            <form action="../CRUD/editar.php" method="POST" enctype="multipart/form-data" class="formulario">
                <input type="hidden" name="id_libro" value="<?php echo (int)$libro["id_libro"]; ?>">

                <label>
                    Título
                    <input type="text" name="titulo" maxlength="200" value="<?php echo htmlspecialchars($libro["titulo"], ENT_QUOTES, "UTF-8"); ?>" required>
                </label>

                <label>
                    Autor
                    <input type="text" name="autor" maxlength="100" value="<?php echo htmlspecialchars($libro["autor"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Editorial
                    <input type="text" name="editorial" maxlength="150" value="<?php echo htmlspecialchars($libro["editorial"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Año de publicación
                    <input type="number" name="fecha_publicacion" min="0" max="2155" value="<?php echo htmlspecialchars($libro["fecha_publicacion"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Idioma
                    <input type="text" name="idioma" maxlength="50" value="<?php echo htmlspecialchars($libro["idioma"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Categoría
                    <select name="categoria">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categorias as $categoria) { ?>
                            <option value="<?php echo $categoria; ?>" <?php echo ($libro["categoria"] == $categoria) ? "selected" : ""; ?>>
                                <?php echo $categoria; ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>

                <label>
                    Estado físico
                    <select name="estado_fisico">
                        <?php foreach (array("Excelente", "Bueno", "Regular", "Malo") as $estado) { ?>
                            <option value="<?php echo $estado; ?>" <?php echo ($libro["estado_fisico"] == $estado) ? "selected" : ""; ?>>
                                <?php echo $estado; ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>

                <label>
                    ISBN
                    <input type="text" name="isbn" maxlength="20" value="<?php echo htmlspecialchars($libro["isbn"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Código único
                    <input type="text" name="codigo_unico" maxlength="30" value="<?php echo htmlspecialchars($libro["codigo_unico"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Estantería
                    <input type="text" name="estanteria" maxlength="50" value="<?php echo htmlspecialchars($libro["estanteria"], ENT_QUOTES, "UTF-8"); ?>">
                </label>

                <label>
                    Cantidad
                    <input type="number" name="cantidad" min="1" value="<?php echo (int)$libro["cantidad"]; ?>" required>
                </label>

                <label>
                    Cambiar portada
                    <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
                </label>

                <label>
                    Descripción
                    <textarea name="descripcion"><?php echo htmlspecialchars($libro["descripcion"], ENT_QUOTES, "UTF-8"); ?></textarea>
                </label>

                <label>
                    <span><input type="checkbox" name="disponible" value="1" <?php echo ((int)$libro["disponible"] == 1) ? "checked" : ""; ?>> Disponible</span>
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Guardar cambios</button>
                    <a class="boton gris" href="../admLibros.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
