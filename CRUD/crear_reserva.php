<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "usuario") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../reservas.php");
    exit();
}

$id_usuario = (int)$_SESSION["id_usuario"];
$id_libro = (int)($_POST["id_libro"] ?? 0);
$dias = (int)($_POST["dias_prestamo"] ?? 8);
$comentarios = trim($_POST["comentarios"] ?? "");

if ($id_libro <= 0 || $dias < 1 || $dias > 8) {
    $_SESSION["mensaje"] = "Selecciona un libro y un plazo entre 1 y 8 días.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../reservas.php");
    exit();
}

mysqli_begin_transaction($conexion);

/* Bloquea el libro mientras se verifica su disponibilidad. */
$consulta_libro = mysqli_prepare(
    $conexion,
    "SELECT disponible, cantidad FROM libro WHERE id_libro = ? FOR UPDATE"
);
mysqli_stmt_bind_param($consulta_libro, "i", $id_libro);
mysqli_stmt_execute($consulta_libro);
$libro = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta_libro));

if (!$libro || (int)$libro["disponible"] != 1 || (int)$libro["cantidad"] < 1) {
    mysqli_rollback($conexion);
    $_SESSION["mensaje"] = "El libro ya no se encuentra disponible para reservar.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../reservas.php");
    exit();
}

$fecha_reserva = date("Y-m-d");
$fecha_devolucion = date("Y-m-d", strtotime("+" . $dias . " days"));

$sql = "INSERT INTO reservas (
            id_usuario, id_libro, fecha_reserva, dias_prestamo,
            fecha_devolucion, estado, comentarios
        ) VALUES (?, ?, ?, ?, ?, 'Pendiente', ?)";

$insertar = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param(
    $insertar,
    "iisiss",
    $id_usuario,
    $id_libro,
    $fecha_reserva,
    $dias,
    $fecha_devolucion,
    $comentarios
);

if (mysqli_stmt_execute($insertar)) {
    mysqli_commit($conexion);
    $_SESSION["mensaje"] = "La solicitud de reserva se registró correctamente.";
    header("Location: ../misReservas.php");
    exit();
}

mysqli_rollback($conexion);
$_SESSION["mensaje"] = "No se pudo registrar la reserva. Inténtalo nuevamente.";
$_SESSION["tipo_mensaje"] = "error";
header("Location: ../reservas.php");
exit();
?>
