<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

$id_reserva = (int)($_POST["id_reserva"] ?? 0);
$estado = $_POST["estado"] ?? "";
$id_admin = (int)$_SESSION["id_admin"];

$estados_permitidos = array(
    "Pendiente",
    "Reservado",
    "Entregado",
    "Vencido",
    "Devuelto",
    "Cancelado"
);

if (!in_array($estado, $estados_permitidos, true)) {
    $_SESSION["mensaje"] = "El estado seleccionado no es válido.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admReservas.php");
    exit();
}

$sql = "UPDATE reservas SET estado = ?, id_admin = ? WHERE id_reserva = ?";
$actualizar = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($actualizar, "sii", $estado, $id_admin, $id_reserva);

if (mysqli_stmt_execute($actualizar)) {
    $_SESSION["mensaje"] = "El estado de la reserva fue actualizado.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar la reserva.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admReservas.php");
exit();
?>
