<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../admUsuarios.php");
    exit();
}

$id_donador = (int)($_POST["id_donador"] ?? 0);

$consulta = mysqli_prepare(
    $conexion,
    "DELETE FROM donadores WHERE id_donador = ?"
);
mysqli_stmt_bind_param($consulta, "i", $id_donador);

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Donador eliminado. El historial de donaciones conserva sus datos.";
} else {
    $_SESSION["mensaje"] = "No se pudo eliminar el donador.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
