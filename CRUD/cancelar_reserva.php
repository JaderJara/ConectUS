<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "usuario") {
    header("Location: ../seccion.php");
    exit();
}

$id_reserva = (int)($_POST["id_reserva"] ?? 0);
$id_usuario = (int)$_SESSION["id_usuario"];

/* Se cambia el estado a Cancelado para conservar el historial de la reserva. */
$sql = "UPDATE reservas
        SET estado = 'Cancelado'
        WHERE id_reserva = ?
          AND id_usuario = ?
          AND estado IN ('Pendiente', 'Reservado')";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "ii", $id_reserva, $id_usuario);
mysqli_stmt_execute($consulta);

if (mysqli_stmt_affected_rows($consulta) > 0) {
    $_SESSION["mensaje"] = "La reserva fue cancelada correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo cancelar la reserva porque ya fue procesada.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../misReservas.php");
exit();
?>
