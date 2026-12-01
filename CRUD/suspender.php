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
$accion = $_POST["accion"] ?? "";
$motivo = trim($_POST["motivo"] ?? "");
$dias = (int)($_POST["dias"] ?? 0);

if ($id_usuario <= 0) {
    $_SESSION["mensaje"] = "No se indicó un usuario válido.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if ($accion == "suspender") {
    if ($dias < 1 || $dias > 365) {
        $_SESSION["mensaje"] = "La suspensión debe durar entre 1 y 365 días.";
        $_SESSION["tipo_mensaje"] = "error";
        header("Location: ../admUsuarios.php");
        exit();
    }

    $suspendido_hasta = date("Y-m-d H:i:s", strtotime("+" . $dias . " days"));

    $sql = "UPDATE usuario
            SET estado = 'suspendido', suspendido_hasta = ?, motivo_suspension = ?
            WHERE id_usuario = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "ssi", $suspendido_hasta, $motivo, $id_usuario);
} elseif ($accion == "reactivar") {
    $sql = "UPDATE usuario
            SET estado = 'activo', suspendido_hasta = NULL, motivo_suspension = NULL
            WHERE id_usuario = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $id_usuario);
} elseif ($accion == "inactivar") {
    $sql = "UPDATE usuario
            SET estado = 'inactivo', suspendido_hasta = NULL, motivo_suspension = ?
            WHERE id_usuario = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "si", $motivo, $id_usuario);
} else {
    $_SESSION["mensaje"] = "La acción seleccionada no es válida.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Estado del usuario actualizado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar el estado del usuario.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
