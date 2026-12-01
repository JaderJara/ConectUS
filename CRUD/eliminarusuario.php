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

$id_usuario = (int)($_POST["id_usuario"] ?? 0);

$consulta = mysqli_prepare(
    $conexion,
    "DELETE FROM usuario WHERE id_usuario = ?"
);
mysqli_stmt_bind_param($consulta, "i", $id_usuario);

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Usuario eliminado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo eliminar el usuario.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
