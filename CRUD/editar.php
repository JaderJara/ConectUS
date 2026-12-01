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

$id = (int)($_POST["id_libro"] ?? 0);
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

if ($id <= 0 || $titulo == "") {
    $_SESSION["mensaje"] = "No se recibieron los datos necesarios para editar el libro.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admLibros.php");
    exit();
}

/* La portada es opcional al editar: si no se carga una nueva, se conserva la anterior. */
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
    }
}

if ($imagen != "") {
    $sql = "UPDATE libro SET
                titulo = ?, autor = ?, fecha_publicacion = NULLIF(?, 0),
                categoria = NULLIF(?, ''), editorial = ?, idioma = ?,
                isbn = NULLIF(?, ''), codigo_unico = NULLIF(?, ''),
                estanteria = ?, estado_fisico = ?, descripcion = ?,
                disponible = ?, cantidad = ?, imagen = ?
            WHERE id_libro = ?";

    $actualizar = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $actualizar,
        "ssissssssssiisi",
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
        $disponible,
        $cantidad,
        $imagen,
        $id
    );
} else {
    $sql = "UPDATE libro SET
                titulo = ?, autor = ?, fecha_publicacion = NULLIF(?, 0),
                categoria = NULLIF(?, ''), editorial = ?, idioma = ?,
                isbn = NULLIF(?, ''), codigo_unico = NULLIF(?, ''),
                estanteria = ?, estado_fisico = ?, descripcion = ?,
                disponible = ?, cantidad = ?
            WHERE id_libro = ?";

    $actualizar = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $actualizar,
        "ssissssssssiii",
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
        $disponible,
        $cantidad,
        $id
    );
}

if (mysqli_stmt_execute($actualizar)) {
    $_SESSION["mensaje"] = "Libro actualizado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar el libro. Revisa los datos ingresados.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admLibros.php");
exit();
?>
