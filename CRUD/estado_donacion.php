<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../admDonaciones.php");
    exit();
}

$id_donacion = (int)($_POST["id_donacion"] ?? 0);
$estado = $_POST["estado_inspeccion"] ?? "";
$observaciones = trim($_POST["observaciones"] ?? "");
$codigo_evaluador = trim($_POST["codigo_evaluador"] ?? "");
$estados_validos = array("Pendiente", "Aprobado", "Rechazado");

if ($id_donacion <= 0 || !in_array($estado, $estados_validos, true)) {
    $_SESSION["mensaje"] = "Los datos de la revisión no son válidos.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admDonaciones.php");
    exit();
}

mysqli_begin_transaction($conexion);

/* Bloquear la solicitud mientras se realiza la aprobación. */
$sql = "SELECT * FROM donacion_libro WHERE id_donacion = ? FOR UPDATE";
$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $id_donacion);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$donacion = mysqli_fetch_assoc($resultado);

if (!$donacion) {
    mysqli_rollback($conexion);
    $_SESSION["mensaje"] = "No se encontró la donación seleccionada.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admDonaciones.php");
    exit();
}

$id_libro_generado = !empty($donacion["id_libro_generado"])
    ? (int)$donacion["id_libro_generado"]
    : null;

if ($id_libro_generado !== null && $estado != "Aprobado") {
    mysqli_rollback($conexion);
    $_SESSION["mensaje"] = "Esta donación ya generó un libro y no puede volver a otro estado.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admDonaciones.php");
    exit();
}

/* Al aprobar por primera vez, crear el libro en el catálogo. */
if ($estado == "Aprobado" && $id_libro_generado === null) {
    $categorias = array(
        "Novela", "Ciencia Ficcion", "Fantasia", "Terror", "Romance",
        "Misterio", "Aventura", "Biografia", "Historia", "Poesia",
        "Drama", "Infantil", "Juvenil", "Educativo", "Tecnologia",
        "Programacion", "Ciencia", "Filosofia", "Psicologia", "Arte",
        "Religion", "Autoayuda", "Salud", "Negocios", "Economia"
    );

    $categoria = $donacion["categoria"];
    if (!in_array($categoria, $categorias, true)) {
        $categoria = "";
    }

    $estados_fisicos = array("Excelente", "Bueno", "Regular", "Malo");
    $estado_fisico = ucfirst(strtolower($donacion["estado_fisico_decl"] ?? "Bueno"));

    if (!in_array($estado_fisico, $estados_fisicos, true)) {
        $estado_fisico = "Bueno";
    }

    $titulo = $donacion["titulo"];
    $autor = $donacion["autor"];
    $anio = (int)$donacion["anio_publicacion"];
    $editorial = $donacion["editorial"];
    $idioma = $donacion["idioma"];
    $imagen = $donacion["imagen"];
    $cantidad = max(1, (int)$donacion["cantidad"]);

    $sql_libro = "INSERT INTO libro (
                        titulo, autor, fecha_publicacion, editorial, idioma,
                        categoria, estado_fisico, imagen, disponible, cantidad
                    ) VALUES (
                        ?, ?, NULLIF(?, 0), ?, ?, NULLIF(?, ''), ?, NULLIF(?, ''), 1, ?
                    )";

    $crear_libro = mysqli_prepare($conexion, $sql_libro);
    mysqli_stmt_bind_param(
        $crear_libro,
        "ssisssssi",
        $titulo,
        $autor,
        $anio,
        $editorial,
        $idioma,
        $categoria,
        $estado_fisico,
        $imagen,
        $cantidad
    );

    if (!mysqli_stmt_execute($crear_libro)) {
        mysqli_rollback($conexion);
        $_SESSION["mensaje"] = "No se pudo agregar el libro al catálogo.";
        $_SESSION["tipo_mensaje"] = "error";
        header("Location: ../admDonaciones.php");
        exit();
    }

    $id_libro_generado = mysqli_insert_id($conexion);
}

$sql_actualizar = "UPDATE donacion_libro
                   SET estado_inspeccion = ?, observaciones = ?,
                       codigo_evaluador = ?, id_libro_generado = ?
                   WHERE id_donacion = ?";
$actualizar = mysqli_prepare($conexion, $sql_actualizar);
mysqli_stmt_bind_param(
    $actualizar,
    "sssii",
    $estado,
    $observaciones,
    $codigo_evaluador,
    $id_libro_generado,
    $id_donacion
);

if (mysqli_stmt_execute($actualizar)) {
    mysqli_commit($conexion);

    if ($estado == "Aprobado") {
        $_SESSION["mensaje"] = "Donación aprobada. El libro ya está disponible en el catálogo.";
    } else {
        $_SESSION["mensaje"] = "Estado de la donación actualizado correctamente.";
    }
} else {
    mysqli_rollback($conexion);
    $_SESSION["mensaje"] = "No se pudo actualizar la donación.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admDonaciones.php");
exit();
?>
