<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../admLibros.php");
    exit();
}

$titulo = trim($_POST["titulo"] ?? "");
$autor = trim($_POST["autor"] ?? "");
$editorial = trim($_POST["editorial"] ?? "");
$anio = (int)($_POST["fecha_publicacion"] ?? 0);
$idioma = trim($_POST["idioma"] ?? "Español");
$categoria = trim($_POST["categoria"] ?? "");
$estado = trim($_POST["estado_fisico"] ?? "Bueno");
$isbn = trim($_POST["isbn"] ?? "");
$codigo = trim($_POST["codigo_unico"] ?? "");
$estanteria = trim($_POST["estanteria"] ?? "");
$cantidad = max(1, (int)($_POST["cantidad"] ?? 1));
$descripcion = trim($_POST["descripcion"] ?? "");
$disponible = isset($_POST["disponible"]) ? 1 : 0;
$imagen = "";

if ($titulo == "") {
    $_SESSION["mensaje"] = "El título del libro es obligatorio.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/agregarlibro.php");
    exit();
}

/* Guardar la portada si el administrador seleccionó una imagen. */
if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == UPLOAD_ERR_OK) {
    $tipo = mime_content_type($_FILES["imagen"]["tmp_name"]);
    $extensiones = array(
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif"
    );

    if (isset($extensiones[$tipo]) && $_FILES["imagen"]["size"] <= 5 * 1024 * 1024) {
        if (!is_dir("../uploads/libros")) {
            mkdir("../uploads/libros", 0755, true);
        }

        $nombre_archivo = bin2hex(random_bytes(12)) . "." . $extensiones[$tipo];

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], "../uploads/libros/" . $nombre_archivo)) {
            $imagen = "uploads/libros/" . $nombre_archivo;
        }
    }
}

$sql = "INSERT INTO libro (
            titulo, autor, fecha_publicacion, categoria, editorial, idioma,
            isbn, codigo_unico, estanteria, estado_fisico, descripcion,
            imagen, disponible, cantidad
        ) VALUES (
            ?, ?, NULLIF(?, 0), NULLIF(?, ''), ?, ?, NULLIF(?, ''),
            NULLIF(?, ''), ?, ?, ?, NULLIF(?, ''), ?, ?
        )";

$insertar = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param(
    $insertar,
    "ssisssssssssii",
    $titulo,
    $autor,
    $anio,
    $categoria,
    $editorial,
    $idioma,
    $isbn,
    $codigo,
    $estanteria,
    $estado,
    $descripcion,
    $imagen,
    $disponible,
    $cantidad
);

if (mysqli_stmt_execute($insertar)) {
    $_SESSION["mensaje"] = "Libro agregado correctamente al catálogo.";
} else {
    $_SESSION["mensaje"] = "No se pudo agregar el libro. Revisa que el ISBN o código único no estén repetidos.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admLibros.php");
exit();
?>
