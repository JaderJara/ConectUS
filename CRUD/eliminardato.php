<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

$id_libro = (int)($_POST["id_libro"] ?? 0);

$consulta = mysqli_prepare($conexion, "DELETE FROM libro WHERE id_libro = ?");
mysqli_stmt_bind_param($consulta, "i", $id_libro);

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Libro eliminado del catálogo.";
} else {
    $_SESSION["mensaje"] = "No se pudo eliminar el libro porque tiene información relacionada.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admLibros.php");
exit();
?>
