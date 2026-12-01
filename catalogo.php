<?php
include("config/conexion.php");
session_start();

$busqueda = "";

if (isset($_GET["buscar"])) {
    $busqueda = trim($_GET["buscar"]);
}

if ($busqueda != "") {
    $texto_busqueda = "%" . $busqueda . "%";
    $sql = "SELECT * FROM libro
            WHERE titulo LIKE ?
               OR autor LIKE ?
               OR categoria LIKE ?
               OR editorial LIKE ?
            ORDER BY titulo";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "ssss", $texto_busqueda, $texto_busqueda, $texto_busqueda, $texto_busqueda);
    mysqli_stmt_execute($consulta);
    $libros = mysqli_stmt_get_result($consulta);
} else {
    $libros = mysqli_query($conexion, "SELECT * FROM libro ORDER BY titulo");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de libros - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/catalogo.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="catalog-container">
        <section class="catalog-header">
            <h2>Catálogo General de Libros</h2>
            <p>Explora nuestra colección y descubre los libros disponibles en ConectUS.</p>
        </section>

        <section class="search-filter-section" aria-label="Buscar libros">
            <?php include("includes/mensaje.php"); ?>

            <form action="catalogo.php" method="GET" class="search-wrapper">
                <input
                    type="text"
                    id="search-input"
                    name="buscar"
                    value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, "UTF-8"); ?>"
                    placeholder="Buscar por título, autor, editorial o categoría..."
                    aria-label="Buscar libros"
                >
                <button class="search-btn" type="submit">Buscar</button>
                <a class="clear-search-btn" href="catalogo.php">Limpiar</a>
            </form>
        </section>

        <section class="catalog-grid-section" aria-label="Libros del catálogo">
            <div class="catalog-grid">
                <?php if (mysqli_num_rows($libros) == 0) { ?>
                    <article class="catalog-empty">
                        <h3>No se encontraron libros</h3>
                        <p>Prueba con otro título, autor, editorial o categoría.</p>
                    </article>
                <?php } ?>

                <?php while ($libro = mysqli_fetch_assoc($libros)) {
                    $id_libro = (int)$libro["id_libro"];
                    $estado_libro = ((int)$libro["disponible"] == 1) ? "Disponible" : "No disponible";
                    $descripcion_libro = !empty($libro["descripcion"])
                        ? $libro["descripcion"]
                        : "No hay una descripción disponible para este libro.";
                ?>
                    <article class="book-card">
                        <input
                            type="checkbox"
                            class="flip-toggle"
                            id="book-flip-<?php echo $id_libro; ?>"
                            hidden
                        >

                        <label class="book-inner" for="book-flip-<?php echo $id_libro; ?>">
                            <div class="book-front">
                                <?php if (!empty($libro["imagen"])) { ?>
                                    <img
                                        src="<?php echo htmlspecialchars($libro["imagen"], ENT_QUOTES, "UTF-8"); ?>"
                                        alt="Portada de <?php echo htmlspecialchars($libro["titulo"], ENT_QUOTES, "UTF-8"); ?>"
                                        loading="lazy"
                                    >
                                <?php } else { ?>
                                    <div class="book-cover-placeholder">
                                        <span>ConectUS</span>
                                        <strong><?php echo htmlspecialchars($libro["titulo"], ENT_QUOTES, "UTF-8"); ?></strong>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="book-back">
                                <div class="book-info-content">
                                    <h3><?php echo htmlspecialchars($libro["titulo"], ENT_QUOTES, "UTF-8"); ?></h3>
                                    <p class="synopsis">
                                        <?php echo htmlspecialchars($descripcion_libro, ENT_QUOTES, "UTF-8"); ?>
                                    </p>

                                    <ul class="metadata-list">
                                        <li><strong>Autor:</strong> <?php echo htmlspecialchars($libro["autor"] ?? "No registrado", ENT_QUOTES, "UTF-8"); ?></li>
                                        <li><strong>Editorial:</strong> <?php echo htmlspecialchars($libro["editorial"] ?? "No registrada", ENT_QUOTES, "UTF-8"); ?></li>
                                        <li><strong>Año:</strong> <?php echo htmlspecialchars($libro["fecha_publicacion"] ?? "Sin especificar", ENT_QUOTES, "UTF-8"); ?></li>
                                        <li><strong>Idioma:</strong> <?php echo htmlspecialchars($libro["idioma"] ?? "No especificado", ENT_QUOTES, "UTF-8"); ?></li>
                                        <li><strong>Categoría:</strong> <?php echo htmlspecialchars($libro["categoria"] ?? "Sin categoría", ENT_QUOTES, "UTF-8"); ?></li>
                                        <li><strong>Ejemplares:</strong> <?php echo (int)$libro["cantidad"]; ?></li>
                                        <li><strong>Estado:</strong> <?php echo $estado_libro; ?></li>
                                    </ul>
                                </div>
                            </div>
                        </label>

                        <?php if (!empty($_SESSION["rol"]) && $_SESSION["rol"] == "usuario" && (int)$libro["disponible"] == 1) { ?>
                            <a class="book-reserve-btn" href="reservas.php?id_libro=<?php echo $id_libro; ?>">
                                Solicitar reserva
                            </a>
                        <?php } elseif (empty($_SESSION["rol"])) { ?>
                            <a class="book-reserve-btn" href="seccion.php">Inicia sesión para reservar</a>
                        <?php } ?>
                    </article>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
