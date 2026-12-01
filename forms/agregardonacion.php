<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "donador") {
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
    <title>Registrar donación - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/donaciones.css">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Registrar donación de libro</h1>
            <p>
                Ingresa la información del libro que deseas donar. El administrador revisará la solicitud
                y podrá aprobarla o rechazarla.
            </p>

            <form action="../CRUD/insertardonacion.php" method="POST" enctype="multipart/form-data" class="formulario">
                <label>
                    Título del libro
                    <input type="text" name="titulo" maxlength="255" required>
                </label>

                <label>
                    Autor
                    <input type="text" name="autor" maxlength="255">
                </label>

                <label>
                    Editorial
                    <input type="text" name="editorial" maxlength="150">
                </label>

                <label>
                    Año de publicación
                    <input type="number" name="anio_publicacion" min="0" max="2155">
                </label>

                <label>
                    Idioma
                    <input type="text" name="idioma" maxlength="50" value="Español">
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
                    Estado físico declarado
                    <select name="estado_fisico_decl" required>
                        <option value="Excelente">Excelente</option>
                        <option value="Bueno" selected>Bueno</option>
                        <option value="Regular">Regular</option>
                        <option value="Malo">Malo</option>
                    </select>
                </label>

                <label>
                    Cantidad de ejemplares
                    <input type="number" name="cantidad" min="1" max="100" value="1" required>
                </label>

                <label>
                    Foto de portada
                    <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
                </label>

                <label>
                    Comentarios o condiciones de entrega
                    <textarea name="comentarios"></textarea>
                </label>

                <div class="acciones">
                    <button class="boton" type="submit">Enviar donación</button>
                    <a class="boton gris" href="../donaciones.php">Cancelar</a>
                </div>
            </form>

            <p class="nota mt">La fecha límite de entrega se calcula automáticamente: 15 días después de la solicitud.</p>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
