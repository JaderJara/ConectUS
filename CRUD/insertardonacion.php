<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "donador") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../donaciones.php");
    exit();
}

$id_donador = (int)$_SESSION["id_donador"];
$consulta_donador = mysqli_query($conexion, "SELECT * FROM donadores WHERE id_donador = $id_donador LIMIT 1");
$donador = mysqli_fetch_assoc($consulta_donador);

if (!$donador) {
    $_SESSION["mensaje"] = "No se encontró la información de tu cuenta de donador.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../seccion.php");
    exit();
}

$titulo = trim($_POST["titulo"] ?? "");
$autor = trim($_POST["autor"] ?? "");
$editorial = trim($_POST["editorial"] ?? "");
$anio = (int)($_POST["anio_publicacion"] ?? 0);
$idioma = trim($_POST["idioma"] ?? "Español");
$categoria = trim($_POST["categoria"] ?? "");
$estado = trim($_POST["estado_fisico_decl"] ?? "Bueno");
$cantidad = max(1, (int)($_POST["cantidad"] ?? 1));
$comentarios = trim($_POST["comentarios"] ?? "");
$imagen = "";

if ($titulo == "") {
    $_SESSION["mensaje"] = "El título del libro es obligatorio.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/agregardonacion.php");
    exit();
}

/* Guardar la imagen de la portada, si se adjuntó. */
if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == UPLOAD_ERR_OK) {
    $tipo = mime_content_type($_FILES["imagen"]["tmp_name"]);
    $extensiones = array(
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif"
    );

    if (isset($extensiones[$tipo]) && $_FILES["imagen"]["size"] <= 5 * 1024 * 1024) {
        if (!is_dir("../uploads/donaciones")) {
            mkdir("../uploads/donaciones", 0755, true);
        }

        $nombre_archivo = bin2hex(random_bytes(12)) . "." . $extensiones[$tipo];

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], "../uploads/donaciones/" . $nombre_archivo)) {
            $imagen = "uploads/donaciones/" . $nombre_archivo;
        }
    }
}

$sql = "INSERT INTO donacion_libro (
            id_donador, documento, nombres, telefono, direccion, correo,
            titulo, autor, editorial, anio_publicacion, idioma, categoria,
            estado_fisico_decl, cantidad, imagen, fecha_solicitud, comentarios
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, NULLIF(?, 0), ?, ?, ?, ?,
            NULLIF(?, ''), CURDATE(), ?
        )";

$insertar = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param(
    $insertar,
    "issssssssisssiss",
    $id_donador,
    $donador["documento"],
    $donador["nombre"],
    $donador["telefono"],
    $donador["direccion"],
    $donador["correo"],
    $titulo,
    $autor,
    $editorial,
    $anio,
    $idioma,
    $categoria,
    $estado,
    $cantidad,
    $imagen,
    $comentarios
);

if (mysqli_stmt_execute($insertar)) {
    $_SESSION["mensaje"] = "La donación fue registrada y quedó pendiente de revisión.";
    header("Location: ../misDonaciones.php");
    exit();
}

$_SESSION["mensaje"] = "No se pudo registrar la donación. Revisa la información ingresada.";
$_SESSION["tipo_mensaje"] = "error";
header("Location: ../forms/agregardonacion.php");
exit();
?>
