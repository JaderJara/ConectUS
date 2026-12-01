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
$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$clave = $_POST["contraseña"] ?? "";

if ($id_usuario <= 0 || $nombre == "") {
    $_SESSION["mensaje"] = "Verifica los datos del usuario.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if ($correo == "") {
    $correo = null;
}

if ($clave != "") {
    $contrasena_segura = password_hash($clave, PASSWORD_DEFAULT);

    $sql = "UPDATE usuario
            SET nombre = ?, apellido = ?, correo = ?, telefono = ?,
                direccion = ?, `contraseña` = ?
            WHERE id_usuario = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "ssssssi",
        $nombre,
        $apellido,
        $correo,
        $telefono,
        $direccion,
        $contrasena_segura,
        $id_usuario
    );
} else {
    $sql = "UPDATE usuario
            SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?
            WHERE id_usuario = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "sssssi",
        $nombre,
        $apellido,
        $correo,
        $telefono,
        $direccion,
        $id_usuario
    );
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Usuario actualizado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar el usuario. Revisa el correo registrado.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
