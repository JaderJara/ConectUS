<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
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
    <title>Agregar libro - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Agregar libro</h1>
            <p>Completa la información del libro para registrarlo en el catálogo.</p>

            <form action="../CRUD/insertar.php" method="POST" enctype="multipart/form-data" class="formulario">
                <label>
                    Título
                    <input type="text" name="titulo" maxlength="200" required>
                </label>

                <label>
                    Autor
                    <input type="text" name="autor" maxlength="100">
                </label>

                <label>
                    Editorial
                    <input type="text" name="editorial" maxlength="150">
                </label>

                <label>
                    Año de publicación
                    <input type="number" name="fecha_publicacion" min="0" max="2155">
                </label>

                <label>
                    Idioma
                    <input type="text" name="idioma" value="Español" maxlength="50">
                </label>

                <label>
                    Categoría
                    <select name="categoria">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categorias as $categoria) { ?>
                            <option value="<?php echo $categoria; ?>"><?php echo $categoria; ?></option>
                        <?php } ?>
                    </select>
                </label>

                <label>
                    Estado físico
                    <select name="estado_fisico">
                        <option value="Excelente">Excelente</option>
                        <option value="Bueno" selected>Bueno</option>
                        <option value="Regular">Regular</option>
                        <option value="Malo">Malo</option>
                    </select>
                </label>

                <label>
                    ISBN
                    <input type="text" name="isbn" maxlength="20">
                </label>

                <label>
                    Código único
                    <input type="text" name="codigo_unico" maxlength="30">
                </label>

                <label>
                    Estantería
                    <input type="text" name="estanteria" maxlength="50">
                </label>

                <label>
                    Cantidad
                    <input type="number" name="cantidad" min="1" value="1" required>
                </label>

                <label>
                    Portada del libro
                    <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
                </label>

                <label>
                    Descripción
                    <textarea name="descripcion"></textarea>
                </label>

                <label>
                    <span><input type="checkbox" name="disponible" value="1" checked> Disponible</span>
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Guardar libro</button>
                    <a class="boton gris" href="../admLibros.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
